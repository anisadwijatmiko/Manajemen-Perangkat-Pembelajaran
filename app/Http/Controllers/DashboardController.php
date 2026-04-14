<?php

namespace App\Http\Controllers;

use App\Models\PerangkatPembelajaran;
use App\Models\JenisPerangkat;
use App\Models\GuruMapel;
use App\Models\LogAktivitas;
use App\Models\User;
use App\Models\Mapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // ========== UNTUK ADMIN & SUPER ADMIN ==========
        if (in_array($user->role, ['super_admin', 'admin'])) {
            
            // Total file
            $totalFiles = PerangkatPembelajaran::count();
            
            // Total guru (user dengan role karyawan)
            $totalGuru = User::where('role', 'karyawan')->count();
            
            // Total mapel
            $totalMapel = Mapel::count();
            
            // Total jenis perangkat
            $totalJenis = JenisPerangkat::count();
            
            // File menunggu review
            $pendingReview = PerangkatPembelajaran::where('status', 'menunggu')->count();
            
            // File yang perlu perbaikan
            $needRevision = PerangkatPembelajaran::where('status', 'perbaikan')->count();
            
            // File yang sudah disetujui
            $approved = PerangkatPembelajaran::where('status', 'disetujui')->count();
            
            // File terbaru (5 file terakhir)
            $recentFiles = PerangkatPembelajaran::with(['guruMapel.karyawan', 'jenisPerangkat'])
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
            
            // Aktivitas terakhir (5 log terakhir)
            $recentActivities = LogAktivitas::orderBy('created_at', 'desc')
                ->take(5)
                ->get();
            
            return view('dashboard', compact(
                'totalFiles', 'totalGuru', 'totalMapel', 'totalJenis',
                'pendingReview', 'needRevision', 'approved',
                'recentFiles', 'recentActivities'
            ));
        }
        
        // ========== UNTUK KARYAWAN (GURU) ==========
        else {
            // Ambil karyawan dari user yang login
            $karyawan = $user->karyawan;
            $guruMapelIDs = [];
            
            if ($karyawan) {
                $guruMapelIDs = GuruMapel::where('karyawanID', $karyawan->karyawanID)
                    ->pluck('guru_mapelID')
                    ->toArray();
            }
            
            // Total file milik guru ini
            $totalFiles = PerangkatPembelajaran::whereIn('guru_mapelID', $guruMapelIDs)->count();
            
            // File yang perlu direvisi (untuk guru)
            $needRevision = PerangkatPembelajaran::whereIn('guru_mapelID', $guruMapelIDs)
                ->where('status', 'perbaikan')
                ->count();
            
            // Total mapel yang diajar
            $totalMapel = count($guruMapelIDs);
            
            // Total jenis perangkat yang pernah diupload
            $totalJenis = PerangkatPembelajaran::whereIn('guru_mapelID', $guruMapelIDs)
                ->distinct('jenisID')
                ->count('jenisID');
            
            // Target file (total jenis perangkat yang harus diupload)
            $targetFiles = JenisPerangkat::count();
            
            // Progress upload
            $uploadProgress = $targetFiles > 0 ? round(($totalJenis / $targetFiles) * 100) : 0;
            
            // File terbaru milik guru ini (5 file)
            $recentFiles = PerangkatPembelajaran::with(['guruMapel.mataPelajaran', 'jenisPerangkat'])
                ->whereIn('guru_mapelID', $guruMapelIDs)
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
            
            // Aktivitas terakhir milik user ini (5 log)
            $recentActivities = LogAktivitas::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
            
            return view('dashboard_karyawan', compact(
                'totalFiles', 'totalMapel', 'totalJenis', 'needRevision',
                'recentFiles', 'recentActivities', 'targetFiles', 'uploadProgress'
            ));
        }
    }
}