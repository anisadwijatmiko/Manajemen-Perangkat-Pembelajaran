<?php

namespace App\Http\Controllers;

use App\Models\PerangkatPembelajaran;
use App\Models\GuruMapel;
use App\Models\JenisPerangkat;
use App\Models\Karyawan;
use App\Models\LogAktivitas;
use App\Helpers\LogAktivitasHelper;
use App\Notifications\NotifRevisi;
use App\Notifications\NotifUploadUlang;
use App\Models\User;
use App\Models\Favorit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Exports\PerangkatExport;
use App\Exports\AllPerangkatExport;
use App\Exports\JenisPerangkatExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class PerangkatPembelajaranController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $jenisPerangkat = JenisPerangkat::all();
        
        foreach ($jenisPerangkat as $jenis) {
            $query = PerangkatPembelajaran::where('jenisID', $jenis->jenisID);
            
            if ($user->role == 'karyawan' && $user->karyawan) {
                $guruMapelIDs = GuruMapel::where('karyawanID', $user->karyawan->karyawanID)->pluck('guru_mapelID')->toArray();
                $query->whereIn('guru_mapelID', $guruMapelIDs);
            }
            
            $jenis->perangkat_count = $query->count();
        }
        
        return view('perangkat-pembelajaran.index', compact('jenisPerangkat'));
    }

public function byJenis($jenisID, Request $request)
{
    $user = Auth::user();
    $jenis = JenisPerangkat::findOrFail($jenisID);
    
    // Query dasar
    $query = GuruMapel::with(['mataPelajaran', 'karyawan'])
        ->withCount(['perangkat' => function($q) use ($jenisID, $request) {
            $q->where('jenisID', $jenisID);
            
            // Filter STATUS untuk count
            if ($request->filled('status')) {
                $q->where('status', $request->status);
            }
            if ($request->filled('semester')) {
                $q->where('semester', $request->semester);
            }
            if ($request->filled('tahun_ajaran')) {
                $q->where('tahun_ajaran', $request->tahun_ajaran);
            }
        }])
        ->whereHas('perangkat', function($q) use ($jenisID) {
            $q->where('jenisID', $jenisID);
        });
    
    // Filter SEARCH
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->whereHas('mataPelajaran', function($sub) use ($search) {
                $sub->where('nama_mapel', 'like', "%{$search}%");
            })->orWhereHas('karyawan', function($sub) use ($search) {
                $sub->where('nama_karyawan', 'like', "%{$search}%");
            });
        });
    }
    
    // 🔥 FILTER GURU (baru)
    if ($request->filled('guru_id')) {
        $query->where('karyawanID', $request->guru_id);
    }
    
    // 🔥 FILTER KELAS (baru)
    if ($request->filled('kelas')) {
        $query->where('kelas', $request->kelas);
    }
    
    if ($user->role == 'karyawan' && $user->karyawan) {
        $query->where('karyawanID', $user->karyawan->karyawanID);
    }
    
    // Hitung total
    $allMapels = $query->get();
    $totalFiles = $allMapels->sum('perangkat_count');
    $totalActive = $allMapels->where('perangkat_count', '>', 0)->count();
    
    // Paginate
    $mapels = $query->paginate(10)->withQueryString();
    
    // Data untuk filter dropdown
    $semuaGuru = Karyawan::whereHas('guruMapel')->get();
    $daftarTahun = PerangkatPembelajaran::select('tahun_ajaran')->distinct()->pluck('tahun_ajaran');
    
    return view('perangkat-pembelajaran.by-jenis', compact('jenis', 'mapels', 'totalFiles', 'totalActive', 'semuaGuru', 'daftarTahun'));
}
    public function byMapel($jenisID, $guruMapelID, Request $request)
    {
        $user = Auth::user();
        $jenis = JenisPerangkat::findOrFail($jenisID);
        $guruMapel = GuruMapel::with(['mataPelajaran', 'karyawan'])->findOrFail($guruMapelID);
        
        if ($user->role == 'karyawan' && $guruMapel->karyawanID != $user->karyawan->karyawanID) {
            abort(403, 'Anda tidak memiliki akses ke folder ini');
        }
        
        $query = PerangkatPembelajaran::with(['guruMapel.mataPelajaran', 'guruMapel.karyawan'])
            ->where('jenisID', $jenisID)
            ->where('guru_mapelID', $guruMapelID);
        
        // Filter SEARCH
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_dokumen', 'like', "%{$search}%")
                  ->orWhere('tahun_ajaran', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%")
                  ->orWhere('kode_arsip', 'like', "%{$search}%");
            });
        }
        
        // Filter SEMESTER
        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        // Filter STATUS
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // SORT
        $sort = $request->get('sort', 'terbaru');
        switch($sort) {
            case 'terbaru': $query->latest('created_at'); break;
            case 'terlama': $query->oldest('created_at'); break;
            case 'nama_asc': $query->orderBy('nama_dokumen', 'asc'); break;
            case 'nama_desc': $query->orderBy('nama_dokumen', 'desc'); break;
            default: $query->latest('created_at');
        }
        
        $perangkat = $query->paginate(10)->withQueryString();
        $isGuru = ($user->role == 'karyawan');
        
        return view('perangkat-pembelajaran.by-mapel', compact('jenis', 'guruMapel', 'perangkat', 'isGuru'));
    }

    public function create(Request $request)
    {
        $user = Auth::user();
        $selectedGuruMapel = null;
        
        if ($user->role == 'karyawan') {
            if (!$user->karyawan) {
                return redirect()->route('dashboard')->with('error', 'Data karyawan tidak ditemukan! Hubungi admin.');
            }
            
            $guruMapelList = GuruMapel::with(['karyawan', 'mataPelajaran'])
                ->where('karyawanID', $user->karyawan->karyawanID)
                ->get();
            
            if ($guruMapelList->isEmpty()) {
                return redirect()->route('perangkat.index')->with('error', 'Anda belum memiliki mata pelajaran yang diajar. Hubungi admin!');
            }
            
            $selectedGuruMapelID = $request->get('guru_mapelID');
            if ($selectedGuruMapelID) {
                $selectedGuruMapel = GuruMapel::with(['mataPelajaran', 'karyawan'])
                    ->where('guru_mapelID', $selectedGuruMapelID)
                    ->where('karyawanID', $user->karyawan->karyawanID)
                    ->first();
            } else {
                $selectedGuruMapel = $guruMapelList->first();
                $selectedGuruMapelID = $selectedGuruMapel->guru_mapelID ?? null;
            }
        } else {
            $guruMapelList = GuruMapel::with(['karyawan', 'mataPelajaran'])->get();
            $selectedGuruMapelID = $request->get('guru_mapelID');
            if ($selectedGuruMapelID) {
                $selectedGuruMapel = GuruMapel::with(['mataPelajaran', 'karyawan'])->find($selectedGuruMapelID);
            }
        }
        
        $jenisPerangkat = JenisPerangkat::all();
        $selectedJenisID = $request->get('jenis') ?? old('jenisID');
        
        return view('perangkat-pembelajaran.create', compact(
            'guruMapelList', 'jenisPerangkat', 'selectedJenisID', 'selectedGuruMapelID', 'selectedGuruMapel'
        ));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        
        if ($user->role == 'karyawan') {
            $guruMapel = GuruMapel::find($request->guru_mapelID);
            if (!$guruMapel || $guruMapel->karyawanID != $user->karyawan->karyawanID) {
                return back()->with('error', 'Anda tidak boleh mengupload perangkat untuk guru lain!')->withInput();
            }
        }
        
        $request->validate([
            'guru_mapelID' => 'required|exists:guru_mapel,guru_mapelID',
            'jenisID' => 'required|exists:jenis_perangkat,jenisID',
            'tahun_ajaran' => 'required|string|max:9',
            'semester' => 'required|in:Ganjil,Genap,Tahunan',
            'nama_dokumen' => 'required|string|max:100',
            'file' => 'required|file|mimes:pdf|max:10240',
            'keterangan' => 'nullable|string'
        ]);

        $jenis = JenisPerangkat::find($request->jenisID);
        $guruMapel = GuruMapel::with(['mataPelajaran', 'karyawan'])->find($request->guru_mapelID);
        
        $jenisFolder = preg_replace('/[^a-zA-Z0-9]/', '_', $jenis->nama_jenis);
        $tahun = str_replace('/', '-', $request->tahun_ajaran);
        
        $bulanIndonesia = [
            'January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret',
            'April' => 'April', 'May' => 'Mei', 'June' => 'Juni',
            'July' => 'Juli', 'August' => 'Agustus', 'September' => 'September',
            'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember'
        ];
        $bulanInggris = date('F');
        $bulan = $bulanIndonesia[$bulanInggris] ?? $bulanInggris;
        
        $namaGuru = preg_replace('/[^a-zA-Z0-9]/', '_', $guruMapel->karyawan->nama_karyawan);
        $namaMapel = preg_replace('/[^a-zA-Z0-9]/', '_', $guruMapel->mataPelajaran->nama_mapel);
        $timestamp = time();
        $fileName = "{$timestamp}_{$namaGuru}_{$namaMapel}.pdf";
        
        $filePath = $request->file('file')->storeAs(
            "perangkat/{$jenisFolder}/{$tahun}/{$bulan}",
            $fileName,
            'public'
        );

        $tahunSekarang = date('Y');
        $jenisKode = strtoupper(substr($jenis->nama_jenis, 0, 3));
        $lastArsip = PerangkatPembelajaran::whereYear('created_at', $tahunSekarang)->count();
        $urutan = str_pad($lastArsip + 1, 3, '0', STR_PAD_LEFT);
        $kodeArsip = $jenisKode . '-' . $tahunSekarang . '-' . $urutan;

        $perangkat = PerangkatPembelajaran::create([
            'guru_mapelID' => $request->guru_mapelID,
            'jenisID' => $request->jenisID,
            'tahun_ajaran' => $request->tahun_ajaran,
            'semester' => $request->semester,
            'nama_dokumen' => $request->nama_dokumen,
            'file_path' => $filePath,
            'keterangan' => $request->keterangan,
            'kode_arsip' => $kodeArsip,
            'status' => 'menunggu',
            'catatan_revisi' => null
        ]);

        LogAktivitasHelper::catat('UPLOAD', 'perangkat', $perangkat->perangkatID, $request->nama_dokumen, 'Mengunggah file ' . $request->nama_dokumen);

        return redirect()->route('perangkat.index')->with('success', 'Perangkat pembelajaran berhasil ditambahkan! (Kode Arsip: ' . $kodeArsip . ')');
    }

    public function download($id)
    {
        $user = Auth::user();
        $perangkat = PerangkatPembelajaran::with(['guruMapel'])->findOrFail($id);
        
        if ($user->role == 'karyawan') {
            $guruMapelIDs = GuruMapel::where('karyawanID', $user->karyawan->karyawanID)->pluck('guru_mapelID')->toArray();
            if (!in_array($perangkat->guru_mapelID, $guruMapelIDs)) {
                abort(403, 'Anda tidak memiliki akses untuk mendownload perangkat ini');
            }
        }
        
        if (!$perangkat->file_path) {
            return back()->with('error', 'File path tidak ditemukan!');
        }
        
        LogAktivitasHelper::catat('DOWNLOAD', 'perangkat', $perangkat->perangkatID, $perangkat->nama_dokumen, 'Mengunduh file ' . $perangkat->nama_dokumen);
        
        return Storage::disk('public')->download($perangkat->file_path);
    }

    public function edit($id)
    {
        $user = Auth::user();
        $perangkat = PerangkatPembelajaran::findOrFail($id);
        
        $isSuperAdmin = $user->role == 'super_admin';
        $isOwner = false;
        
        if ($user->role == 'karyawan' && $user->karyawan) {
            $isOwner = $perangkat->guruMapel->karyawanID == $user->karyawan->karyawanID;
        }
        
        if ($user->role == 'admin') {
            $isOwner = $perangkat->guruMapel->karyawanID == ($user->karyawan->karyawanID ?? null);
        }
        
        if (!$isSuperAdmin && !$isOwner) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit perangkat ini');
        }
        
        if ($user->role == 'karyawan') {
            $guruMapelList = GuruMapel::with(['karyawan', 'mataPelajaran'])->where('karyawanID', $user->karyawan->karyawanID)->get();
        } else {
            $guruMapelList = GuruMapel::with(['karyawan', 'mataPelajaran'])->get();
        }
        
        $jenisPerangkat = JenisPerangkat::all();
        
        return view('perangkat-pembelajaran.edit', compact('perangkat', 'guruMapelList', 'jenisPerangkat'));
    }

    public function update(Request $request, $id)
    {
        try {
            $user = Auth::user();
            $perangkat = PerangkatPembelajaran::findOrFail($id);
            
            $isSuperAdmin = $user->role == 'super_admin';
            $isOwner = false;
            
            if ($user->role == 'karyawan' && $user->karyawan) {
                $isOwner = $perangkat->guruMapel->karyawanID == $user->karyawan->karyawanID;
            }
            
            if ($user->role == 'admin') {
                $isOwner = $perangkat->guruMapel->karyawanID == ($user->karyawan->karyawanID ?? null);
            }
            
            if (!$isSuperAdmin && !$isOwner) {
                abort(403, 'Anda tidak memiliki akses untuk mengupdate perangkat ini');
            }
            
            $rules = [
                'guru_mapelID' => 'required|exists:guru_mapel,guru_mapelID',
                'jenisID' => 'required|exists:jenis_perangkat,jenisID',
                'tahun_ajaran' => 'required|string|max:9',
                'semester' => 'required|in:Ganjil,Genap,Tahunan',
                'nama_dokumen' => 'required|string|max:100',
                'keterangan' => 'nullable|string',
            ];
            
            if ($request->hasFile('file')) {
                $rules['file'] = 'required|file|mimes:pdf|max:10240';
            }
            
            $validated = $request->validate($rules);
            
            $updateData = [
                'guru_mapelID' => $request->guru_mapelID,
                'jenisID' => $request->jenisID,
                'tahun_ajaran' => $request->tahun_ajaran,
                'semester' => $request->semester,
                'nama_dokumen' => $request->nama_dokumen,
                'keterangan' => $request->keterangan,
            ];
            
            if ($request->hasFile('file')) {
                if ($perangkat->file_path && Storage::disk('public')->exists($perangkat->file_path)) {
                    Storage::disk('public')->delete($perangkat->file_path);
                }
                
                $jenis = JenisPerangkat::find($request->jenisID);
                $guruMapel = GuruMapel::with(['mataPelajaran', 'karyawan'])->find($request->guru_mapelID);
                
                $jenisFolder = preg_replace('/[^a-zA-Z0-9]/', '_', $jenis->nama_jenis);
                $tahun = str_replace('/', '-', $request->tahun_ajaran);
                
                $bulanIndonesia = [
                    'January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret',
                    'April' => 'April', 'May' => 'Mei', 'June' => 'Juni',
                    'July' => 'Juli', 'August' => 'Agustus', 'September' => 'September',
                    'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember'
                ];
                $bulanInggris = date('F');
                $bulan = $bulanIndonesia[$bulanInggris] ?? $bulanInggris;
                
                $namaGuru = preg_replace('/[^a-zA-Z0-9]/', '_', $guruMapel->karyawan->nama_karyawan);
                $namaMapel = preg_replace('/[^a-zA-Z0-9]/', '_', $guruMapel->mataPelajaran->nama_mapel);
                $timestamp = time();
                $fileName = "{$timestamp}_{$namaGuru}_{$namaMapel}.pdf";
                
                $filePath = $request->file('file')->storeAs(
                    "perangkat/{$jenisFolder}/{$tahun}/{$bulan}",
                    $fileName,
                    'public'
                );
                
                $updateData['file_path'] = $filePath;
            }
            
            $perangkat->update($updateData);
            
            if ($request->hasFile('file')) {
                $perangkat->update(['status' => 'menunggu', 'catatan_revisi' => null]);
                
                $admins = User::whereIn('role', ['super_admin', 'admin'])->get();
                $guruNama = $user->karyawan->nama_karyawan ?? $user->name;
                
                foreach ($admins as $admin) {
                    $admin->notify(new NotifUploadUlang($perangkat, $guruNama));
                }
            }
            
            LogAktivitasHelper::catat('EDIT', 'perangkat', $perangkat->perangkatID, $request->nama_dokumen, 'Memperbarui file ' . $request->nama_dokumen);
            
            return redirect()->route('perangkat.index')->with('success', 'Perangkat pembelajaran berhasil diperbarui!');
                
        } catch (\Exception $e) {
            \Log::error('Update error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        $user = Auth::user();
        $perangkat = PerangkatPembelajaran::findOrFail($id);
        
        $isSuperAdmin = $user->role == 'super_admin';
        $isOwner = false;
        
        if ($user->role == 'karyawan' && $user->karyawan) {
            $isOwner = $perangkat->guruMapel->karyawanID == $user->karyawan->karyawanID;
        }
        
        if ($user->role == 'admin') {
            $isOwner = $perangkat->guruMapel->karyawanID == ($user->karyawan->karyawanID ?? null);
        }
        
        if (!$isSuperAdmin && !$isOwner) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus perangkat ini');
        }
        
        LogAktivitasHelper::catat('HAPUS', 'perangkat', $perangkat->perangkatID, $perangkat->nama_dokumen, 'Menghapus file ' . $perangkat->nama_dokumen);
        
        if ($perangkat->file_path && Storage::disk('public')->exists($perangkat->file_path)) {
            Storage::disk('public')->delete($perangkat->file_path);
        }
        
        $perangkat->delete();
        return back()->with('success', 'Perangkat pembelajaran berhasil dihapus!');
    }

    public function show($id)
    {
        $user = Auth::user();
        $perangkat = PerangkatPembelajaran::with(['guruMapel.karyawan', 'guruMapel.mataPelajaran', 'jenisPerangkat'])->findOrFail($id);
        
        if ($user->role == 'karyawan') {
            $guruMapelIDs = GuruMapel::where('karyawanID', $user->karyawan->karyawanID)->pluck('guru_mapelID')->toArray();
            if (!in_array($perangkat->guru_mapelID, $guruMapelIDs)) {
                abort(403, 'Anda tidak memiliki akses ke perangkat ini');
            }
        }
        
        return view('perangkat-pembelajaran.show', compact('perangkat'));
    }

    public function preview($id)
    {
        $user = Auth::user();
        $perangkat = PerangkatPembelajaran::findOrFail($id);
        
        if ($user->role == 'karyawan') {
            $guruMapelIDs = GuruMapel::where('karyawanID', $user->karyawan->karyawanID)->pluck('guru_mapelID')->toArray();
            if (!in_array($perangkat->guru_mapelID, $guruMapelIDs)) {
                abort(403);
            }
        }
        
        LogAktivitasHelper::catat('PREVIEW', 'perangkat', $perangkat->perangkatID, $perangkat->nama_dokumen, 'Pratinjau file ' . $perangkat->nama_dokumen);
        
        if (!$perangkat->file_path || !Storage::disk('public')->exists($perangkat->file_path)) {
            abort(404, 'File tidak ditemukan!');
        }
        
        return response()->file(Storage::disk('public')->path($perangkat->file_path), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . basename($perangkat->file_path) . '"'
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $user = Auth::user();
        
        if (!in_array($user->role, ['super_admin', 'admin'])) {
            abort(403, 'Anda tidak memiliki akses untuk mereview perangkat ini');
        }
        
        $perangkat = PerangkatPembelajaran::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:menunggu,perbaikan,disetujui',
            'catatan_revisi' => 'nullable|string'
        ]);
        
        $perangkat->update([
            'status' => $request->status,
            'catatan_revisi' => $request->catatan_revisi
        ]);
        
        LogAktivitasHelper::catat('REVIEW', 'perangkat', $perangkat->perangkatID, $perangkat->nama_dokumen, 'Mereview file: ' . $perangkat->nama_dokumen . ' - Status: ' . $request->status);
        
        if ($request->status == 'perbaikan') {
            $guruUser = User::whereHas('karyawan', function($q) use ($perangkat) {
                $q->where('karyawanID', $perangkat->guruMapel->karyawanID);
            })->first();
            
            if ($guruUser) {
                $guruUser->notify(new NotifRevisi($perangkat, $request->status, $request->catatan_revisi));
            }
        }
        
        return back()->with('success', 'Status perangkat berhasil diperbarui!');
    }

public function logAktivitas(Request $request)
{
    $query = LogAktivitas::orderBy('created_at', 'desc');
    
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('user_nama', 'like', "%{$search}%")
              ->orWhere('target_nama', 'like', "%{$search}%");
        });
    }
    
    if ($request->filled('aksi')) {
        $query->where('aksi', $request->aksi);
    }
    
    $logs = $query->paginate(10);
    
    return view('perangkat-pembelajaran.log-aktivitas', compact('logs'));
}

    // Tambahkan method ini di PerangkatPembelajaranController.php

public function exportByJenisExcel($jenisID, Request $request)
{
    $jenis = JenisPerangkat::findOrFail($jenisID);
    
    // TAMBAHKAN LOG
    LogAktivitasHelper::catat(
        'EXPORT',
        'perangkat',
        null,
        'Export Excel ' . $jenis->nama_jenis,
        'Filter: ' . ($request->filled('guru_id') ? 'Guru=' . $request->guru_id . ' | ' : '') .
        ($request->filled('status') ? 'Status=' . $request->status . ' | ' : '') .
        ($request->filled('semester') ? 'Semester=' . $request->semester . ' | ' : '') .
        ($request->filled('kelas') ? 'Kelas=' . $request->kelas : 'Semua')
    );
    
    // Ambil data guru mapel dengan filter
    $query = GuruMapel::with(['mataPelajaran', 'karyawan'])
        ->withCount(['perangkat' => function($q) use ($jenisID, $request) {
            $q->where('jenisID', $jenisID);
            if ($request->filled('status')) $q->where('status', $request->status);
            if ($request->filled('semester')) $q->where('semester', $request->semester);
            if ($request->filled('tahun_ajaran')) $q->where('tahun_ajaran', $request->tahun_ajaran);
        }])
        ->whereHas('perangkat', function($q) use ($jenisID) {
            $q->where('jenisID', $jenisID);
        });
    
    if ($request->filled('guru_id')) {
        $query->where('karyawanID', $request->guru_id);
    }
    if ($request->filled('kelas')) {
        $query->where('kelas', $request->kelas);
    }
    
    $data = $query->get();
    
    $namaFile = 'Laporan_' . $jenis->nama_jenis;
    if ($request->filled('guru_id')) {
        $guru = Karyawan::find($request->guru_id);
        if ($guru) $namaFile .= '_' . $guru->nama_karyawan;
    }
    if ($request->filled('status')) $namaFile .= '_' . ucfirst($request->status);
    if ($request->filled('semester')) $namaFile .= '_' . $request->semester;
    $namaFile .= '_' . date('Ymd_His') . '.xlsx';
    
    return Excel::download(new JenisPerangkatExport($jenis, $data, $request), $namaFile);
}

public function exportByJenisPDF($jenisID, Request $request)
{
    $jenis = JenisPerangkat::findOrFail($jenisID);
    
    // TAMBAHKAN LOG
    LogAktivitasHelper::catat(
        'EXPORT',
        'perangkat',
        null,
        'Export PDF ' . $jenis->nama_jenis,
        'Filter: ' . ($request->filled('guru_id') ? 'Guru=' . $request->guru_id . ' | ' : '') .
        ($request->filled('status') ? 'Status=' . $request->status . ' | ' : '') .
        ($request->filled('semester') ? 'Semester=' . $request->semester . ' | ' : '') .
        ($request->filled('kelas') ? 'Kelas=' . $request->kelas : 'Semua')
    );
    
    $query = GuruMapel::with(['mataPelajaran', 'karyawan'])
        ->withCount(['perangkat' => function($q) use ($jenisID, $request) {
            $q->where('jenisID', $jenisID);
            if ($request->filled('status')) $q->where('status', $request->status);
            if ($request->filled('semester')) $q->where('semester', $request->semester);
            if ($request->filled('tahun_ajaran')) $q->where('tahun_ajaran', $request->tahun_ajaran);
        }])
        ->whereHas('perangkat', function($q) use ($jenisID) {
            $q->where('jenisID', $jenisID);
        });
    
    if ($request->filled('guru_id')) {
        $query->where('karyawanID', $request->guru_id);
    }
    if ($request->filled('kelas')) {
        $query->where('kelas', $request->kelas);
    }
    
    $data = $query->get();
    $totalFiles = $data->sum('perangkat_count');
    
    $namaFile = 'Laporan_' . $jenis->nama_jenis . '_' . date('Ymd_His') . '.pdf';
    
    $pdf = PDF::loadView('perangkat-pembelajaran.exports.export-by-jenis-pdf', compact('jenis', 'data', 'totalFiles', 'request'));
    $pdf->setPaper('a4', 'landscape');
    
    return $pdf->download($namaFile);
}

public function exportAllExcel(Request $request)
{
    // TAMBAHKAN LOG
    LogAktivitasHelper::catat(
        'EXPORT',
        'perangkat',
        null,
        'Export Excel Semua Perangkat',
        'Filter: ' . ($request->filled('jenisID') ? 'Jenis=' . $request->jenisID . ' | ' : '') .
        ($request->filled('semester') ? 'Semester=' . $request->semester . ' | ' : '') .
        ($request->filled('status') ? 'Status=' . $request->status : 'Semua Data')
    );
    
    $filename = 'Laporan_Semua_Perangkat_' . date('Ymd_His') . '.xlsx';
    return Excel::download(new AllPerangkatExport($request), $filename);
}

public function exportAllPDF(Request $request)
{
    // TAMBAHKAN LOG
    LogAktivitasHelper::catat(
        'EXPORT',
        'perangkat',
        null,
        'Export PDF Semua Perangkat',
        'Filter: ' . ($request->filled('jenisID') ? 'Jenis=' . $request->jenisID . ' | ' : '') .
        ($request->filled('semester') ? 'Semester=' . $request->semester . ' | ' : '') .
        ($request->filled('status') ? 'Status=' . $request->status : 'Semua Data')
    );
    
    $query = PerangkatPembelajaran::with(['guruMapel.karyawan', 'guruMapel.mataPelajaran', 'jenisPerangkat']);
    
    if ($request->search) {
        $query->where('nama_dokumen', 'like', '%' . $request->search . '%');
    }
    if ($request->semester) {
        $query->where('semester', $request->semester);
    }
    if ($request->status) {
        $query->where('status', $request->status);
    }
    
    $perangkat = $query->get();
    $total = $perangkat->count();
    
    $pdf = PDF::loadView('perangkat-pembelajaran.exports.export-all-pdf', compact('perangkat', 'total'));
    $pdf->setPaper('a4', 'landscape');
    
    return $pdf->download('Laporan_Semua_Perangkat_' . date('Ymd_His') . '.pdf');
}

public function exportExcel($jenisID, $guruMapelID, Request $request)
{
    $jenis = JenisPerangkat::findOrFail($jenisID);
    $guruMapel = GuruMapel::with(['karyawan', 'mataPelajaran'])->findOrFail($guruMapelID);
    
    // TAMBAHKAN LOG
    LogAktivitasHelper::catat(
        'EXPORT',
        'perangkat',
        null,
        'Export Excel ' . $jenis->nama_jenis . ' - ' . $guruMapel->mataPelajaran->nama_mapel,
        'Filter: ' . ($request->filled('semester') ? 'Semester=' . $request->semester . ' | ' : '') .
        ($request->filled('status') ? 'Status=' . $request->status : 'Semua Data')
    );
    
    $search = $request->input('search');
    $semester = $request->input('semester');
    $status = $request->input('status');
    $sort = $request->input('sort', 'terbaru');
    
    $query = PerangkatPembelajaran::with(['guruMapel.mataPelajaran', 'guruMapel.karyawan', 'jenisPerangkat'])
        ->where('jenisID', $jenisID)
        ->where('guru_mapelID', $guruMapelID);
    
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('nama_dokumen', 'like', "%{$search}%")
              ->orWhere('tahun_ajaran', 'like', "%{$search}%")
              ->orWhere('keterangan', 'like', "%{$search}%")
              ->orWhere('kode_arsip', 'like', "%{$search}%");
        });
    }
    
    if ($semester) {
        $query->where('semester', $semester);
    }

    if ($status) {
        $query->where('status', $status);
    }
    
    switch($sort) {
        case 'terbaru': $query->latest('created_at'); break;
        case 'terlama': $query->oldest('created_at'); break;
        case 'nama_asc': $query->orderBy('nama_dokumen', 'asc'); break;
        case 'nama_desc': $query->orderBy('nama_dokumen', 'desc'); break;
        default: $query->latest('created_at');
    }
    
    $perangkat = $query->get();
    
    $export = new PerangkatExport($jenisID, $guruMapelID, $request);
    return Excel::download($export, 'perangkat_' . date('Y-m-d') . '.xlsx');
}

public function exportPDF($jenisID, $guruMapelID, Request $request)
{
    $jenis = JenisPerangkat::findOrFail($jenisID);
    $guruMapel = GuruMapel::with(['karyawan', 'mataPelajaran'])->findOrFail($guruMapelID);
    
    // TAMBAHKAN LOG
    LogAktivitasHelper::catat(
        'EXPORT',
        'perangkat',
        null,
        'Export PDF ' . $jenis->nama_jenis . ' - ' . $guruMapel->mataPelajaran->nama_mapel,
        'Filter: ' . ($request->filled('semester') ? 'Semester=' . $request->semester . ' | ' : '') .
        ($request->filled('status') ? 'Status=' . $request->status : 'Semua Data')
    );
    
    $search = $request->input('search');
    $semester = $request->input('semester');
    $status = $request->input('status');
    $sort = $request->input('sort', 'terbaru');
    
    $query = PerangkatPembelajaran::with(['guruMapel.karyawan', 'guruMapel.mataPelajaran', 'jenisPerangkat'])
        ->where('jenisID', $jenisID)
        ->where('guru_mapelID', $guruMapelID);
    
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('nama_dokumen', 'like', "%{$search}%")
              ->orWhere('tahun_ajaran', 'like', "%{$search}%")
              ->orWhere('keterangan', 'like', "%{$search}%")
              ->orWhere('kode_arsip', 'like', "%{$search}%");
        });
    }
    
    if ($semester) {
        $query->where('semester', $semester);
    }

    if ($status) {
        $query->where('status', $status);
    }
    
    switch($sort) {
        case 'terbaru': $query->latest('created_at'); break;
        case 'terlama': $query->oldest('created_at'); break;
        case 'nama_asc': $query->orderBy('nama_dokumen', 'asc'); break;
        case 'nama_desc': $query->orderBy('nama_dokumen', 'desc'); break;
        default: $query->latest('created_at');
    }
    
    $perangkat = $query->get();
    
$pdf = Pdf::loadView('perangkat-pembelajaran.exports.export-pdf', compact('perangkat', 'jenis', 'guruMapel'));
    return $pdf->download('laporan_perangkat_' . date('Y-m-d') . '.pdf');
}
        /**
     * Toggle favorit (tambah/hapus)
     */
    public function toggleFavorit($id)
    {
        $user = Auth::user();
        $perangkat = PerangkatPembelajaran::findOrFail($id);
        
        // Cek apakah sudah difavorit
        $favorit = \App\Models\Favorit::where('userID', $user->id)
                      ->where('perangkatID', $id)
                      ->first();
        
        if ($favorit) {
            $favorit->delete();
            $pesan = '⭐ File dihapus dari favorit!';
        } else {
            \App\Models\Favorit::create([
                'userID' => $user->id,
                'perangkatID' => $id
            ]);
            $pesan = '⭐ File ditambahkan ke favorit!';
        }
        
        return back()->with('success', $pesan);
    }

public function daftarFavorit(Request $request)
{
    $user = Auth::user();
    
    $query = \App\Models\Favorit::with(['perangkat.guruMapel.mataPelajaran', 'perangkat.jenisPerangkat'])
        ->where('userID', $user->id);
    
    // SEARCH (opsional, biar bisa nyari favorit)
    if ($request->filled('search')) {
        $search = $request->search;
        $query->whereHas('perangkat', function($q) use ($search) {
            $q->where('nama_dokumen', 'like', "%{$search}%")
              ->orWhere('kode_arsip', 'like', "%{$search}%");
        });
    }
    
    $favorit = $query->orderBy('created_at', 'desc')->paginate(10); // ← GANTI 1 JADI 10
    
    return view('perangkat-pembelajaran.favorit', compact('favorit'));
}

}