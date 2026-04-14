<?php

namespace App\Http\Controllers;

use App\Models\GuruMapel;
use App\Models\Karyawan;
use App\Models\Mapel;
use App\Models\PerangkatPembelajaran;
use App\Models\JenisPerangkat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuruMapelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $user = auth()->user();
    $search = $request->get('search');
    
    $query = GuruMapel::with(['karyawan', 'mataPelajaran']);
    
    if ($user->role === 'karyawan') {
        $karyawan = Karyawan::where('user_id', $user->id)->first();
        if ($karyawan) {
            $query->where('karyawanID', $karyawan->karyawanID);
        } else {
            $query->whereRaw('1 = 0');
        }
    }
    
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->whereHas('karyawan', function($subq) use ($search) {
                $subq->where('nama_karyawan', 'like', "%{$search}%");
            })->orWhereHas('mataPelajaran', function($subq) use ($search) {
                $subq->where('nama_mapel', 'like', "%{$search}%");
            });
        });
    }
    
    // KARYAWAN MODE (tanpa grouping)
if ($user->role === 'karyawan') {
    $guruMapel = $query->orderBy('created_at', 'desc')->paginate(10);
    $isKaryawanMode = true;
    
    if ($request->ajax()) {
        return view('guru-mapel.partials.table-body-karyawan', compact('guruMapel', 'isKaryawanMode'));
    }
    return view('guru-mapel.index', compact('guruMapel', 'isKaryawanMode'));
}

// ADMIN MODE (dengan grouping)
$guruMapelList = $query->orderBy('created_at', 'desc')->get();
$grouped = $guruMapelList->groupBy('karyawanID');

$currentPage = $request->get('page', 1);
$perPage = 10;
$currentItems = $grouped->slice(($currentPage - 1) * $perPage, $perPage)->values();

$guruMapel = new \Illuminate\Pagination\LengthAwarePaginator(
    $currentItems,
    $grouped->count(),
    $perPage,
    $currentPage,
    ['path' => $request->url(), 'query' => $request->query()]
);

$isKaryawanMode = false;

if ($request->ajax()) {
    // KEMBALIKAN FULL VIEW (KAYAK JABATAN), BUKAN PARTIAL
    return view('guru-mapel.index', compact('guruMapel', 'isKaryawanMode'));
}

return view('guru-mapel.index', compact('guruMapel', 'isKaryawanMode'));
    
    // ADMIN MODE (dengan grouping)
    $guruMapelList = $query->orderBy('created_at', 'desc')->get();
    $grouped = $guruMapelList->groupBy('karyawanID');
    
    $currentPage = $request->get('page', 1);
    $perPage = 10;
    $currentItems = $grouped->slice(($currentPage - 1) * $perPage, $perPage)->values();
    
    $guruMapel = new \Illuminate\Pagination\LengthAwarePaginator(
        $currentItems,
        $grouped->count(),
        $perPage,
        $currentPage,
        ['path' => $request->url(), 'query' => $request->query()]
    );
    
    $isKaryawanMode = false;
    
    if ($request->ajax()) {
        return view('guru-mapel.partials.table-body', compact('guruMapel', 'isKaryawanMode'));
    }
    
    return view('guru-mapel.index', compact('guruMapel', 'isKaryawanMode'));
}

// GuruMapelController.php
public function mapelKaryawan(Request $request)
{
    $karyawan = Auth::user()->karyawan;
    
    if (!$karyawan) {
        return redirect()->route('dashboard')->with('error', 'Data karyawan tidak ditemukan.');
    }
    
    $mapelKaryawan = GuruMapel::with('mataPelajaran')
        ->where('karyawanID', $karyawan->karyawanID)
        ->when($request->search, function($query) use ($request) {
            $search = $request->search;
            $query->whereHas('mataPelajaran', function($q) use ($search) {
                $q->where('nama_mapel', 'like', "%{$search}%");
            })->orWhere('kelas', 'like', "%{$search}%");
        })
        ->orderBy('created_at', 'desc')
        ->paginate(10)
        ->withQueryString();
    
    return view('guru-mapel.mapel-karyawan', compact('mapelKaryawan', 'karyawan'));
}
/**
 * Ambil daftar mapel yang diajar oleh seorang guru
 */
public function getMapelByGuru($karyawanID)
{
    $guruMapel = GuruMapel::with('mataPelajaran')
        ->where('karyawanID', $karyawanID)
        ->get();
    
    $mapelList = [];
    foreach ($guruMapel as $item) {
        $mapelList[] = [
            'guru_mapelID' => $item->guru_mapelID,
            'nama_mapel' => $item->mataPelajaran->nama_mapel,
            'kelas' => $item->kelas,
            'tahun_ajaran' => $item->tahun_ajaran,
            'status' => $item->status
        ];
    }
    
    return response()->json(['mapelList' => $mapelList]);
}

/**
 * Ambil jenis perangkat berdasarkan guru_mapelID
 */
public function getJenisByMapel($guruMapelID)
{
    $perangkat = PerangkatPembelajaran::with('jenisPerangkat')
        ->where('guru_mapelID', $guruMapelID)
        ->get();
    
    $jenisList = [];
    foreach ($perangkat as $p) {
        if (!isset($jenisList[$p->jenisID])) {
            $jenisList[$p->jenisID] = [
                'jenisID' => $p->jenisID,
                'nama_jenis' => $p->jenisPerangkat->nama_jenis,
                'total_file' => 0
            ];
        }
        $jenisList[$p->jenisID]['total_file']++;
    }
    
    return response()->json(['jenisList' => array_values($jenisList)]);
}

/**
 * Ambil file berdasarkan jenisID dan guru_mapelID
 */
public function getFilesByJenis($guruMapelID, $jenisID)
{
    $files = PerangkatPembelajaran::where('guru_mapelID', $guruMapelID)
        ->where('jenisID', $jenisID)
        ->orderBy('created_at', 'desc')
        ->get(['perangkatID', 'nama_dokumen', 'file_path', 'tahun_ajaran', 'semester', 'created_at']);
    
    return response()->json(['files' => $files]);
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = auth()->user();
        
        if (in_array($user->role, ['super_admin', 'admin'])) {
            $karyawans = Karyawan::whereHas('jabatan', function($q) {
                $q->where('nama_jabatan', 'like', '%guru%')
                  ->orWhere('nama_jabatan', 'like', '%pengajar%')
                  ->orWhere('nama_jabatan', 'like', '%waka%')
                  ->orWhere('nama_jabatan', 'like', '%kurikulum%');
            })->orWhereDoesntHave('jabatan')->get();
        } else {
            $karyawan = Karyawan::where('user_id', $user->id)->first();
            $karyawans = $karyawan ? collect([$karyawan]) : collect([]);
        }
        
        $mapels = Mapel::all();

        return view('guru-mapel.create', compact('karyawans', 'mapels'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'karyawanID' => 'required|integer|exists:karyawan,karyawanID',
            'mapelID' => 'required|integer|exists:mata_pelajaran,mapelID',
            'tahun_ajaran' => 'required|string|max:9',
            'kelas' => 'required|string|max:10',
            'status' => 'required|in:aktif,tidak_aktif',
        ]);

        GuruMapel::create($request->all());

        return redirect()->route('gurumapel.index')
                         ->with('success', 'Data guru mapel berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $guruMapel = GuruMapel::with(['karyawan', 'mataPelajaran'])->findOrFail($id);
        return view('guru-mapel.show', compact('guruMapel'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
{
    $guruMapel = GuruMapel::findOrFail($id);
    $user = auth()->user();
    
    // Karyawan hanya bisa edit data miliknya sendiri
    if ($user->role === 'karyawan') {
        $karyawan = Karyawan::where('user_id', $user->id)->first();
        if (!$karyawan || $karyawan->karyawanID != $guruMapel->karyawanID) {
            abort(403, 'Anda tidak memiliki akses ke data ini.');
        }
    }
    
    if (in_array($user->role, ['super_admin', 'admin'])) {
        $karyawans = Karyawan::whereHas('jabatan', function($q) {
            $q->where('nama_jabatan', 'like', '%guru%')
              ->orWhere('nama_jabatan', 'like', '%pengajar%')
              ->orWhere('nama_jabatan', 'like', '%waka%')
              ->orWhere('nama_jabatan', 'like', '%kurikulum%');
        })->orWhereDoesntHave('jabatan')->get();
    } else {
        $karyawan = Karyawan::where('user_id', $user->id)->first();
        $karyawans = $karyawan ? collect([$karyawan]) : collect([]);
    }
    
    $mapels = Mapel::all();

    return view('guru-mapel.edit', compact('guruMapel', 'karyawans', 'mapels'));
}
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $request->validate([
        'karyawanID' => 'required|integer|exists:karyawan,karyawanID',
        'mapelID' => 'required|integer|exists:mata_pelajaran,mapelID',
        'tahun_ajaran' => 'required|string|max:9',
        'kelas' => 'required|string|max:10',
        'status' => 'required|in:aktif,tidak_aktif',
    ]);

    $guruMapel = GuruMapel::findOrFail($id);
    $user = auth()->user();
    
    // Karyawan hanya bisa update data miliknya sendiri
    if ($user->role === 'karyawan') {
        $karyawan = Karyawan::where('user_id', $user->id)->first();
        if (!$karyawan || $karyawan->karyawanID != $guruMapel->karyawanID) {
            abort(403, 'Anda tidak memiliki akses ke data ini.');
        }
    }
    
    $guruMapel->update($request->all());

    return redirect()->route('gurumapel.index')
                     ->with('success', 'Data guru mapel berhasil diperbarui!');
}

    /**
     * Remove the specified resource from storage.
     */
   public function destroy($id)
{
    $user = auth()->user();
    if ($user->role === 'admin') {
        abort(403, 'Admin tidak memiliki izin untuk menghapus data jenis perangkat');
    }

    $guruMapel = GuruMapel::findOrFail($id);
    $user = auth()->user();
    
    if ($user->role === 'admin') {
        abort(403, 'Admin tidak memiliki izin untuk menghapus data.');
    }
    
    if ($user->role === 'karyawan') {
        $karyawan = Karyawan::where('user_id', $user->id)->first();
        if (!$karyawan || $karyawan->karyawanID != $guruMapel->karyawanID) {
            abort(403, 'Anda tidak memiliki akses ke data ini.');
        }
    }
    
    $guruMapel->delete();

    if (request()->ajax()) {
        return response()->json(['success' => true, 'message' => 'Mapel berhasil dihapus']);
    }

    return redirect()->route('gurumapel.index')
                     ->with('success', 'Data guru mapel berhasil dihapus!');
}

    public function getPerangkatData(Request $request, $guruMapelID)
    {
        $user = Auth::user();
        $guruMapel = GuruMapel::findOrFail($guruMapelID);
        
        if ($user->role === 'karyawan') {
            $karyawan = Karyawan::where('user_id', $user->id)->first();
            if (!$karyawan || $karyawan->karyawanID != $guruMapel->karyawanID) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
        }
        
        if ($request->has('jenisID')) {
            $files = PerangkatPembelajaran::where('guru_mapelID', $guruMapelID)
                ->where('jenisID', $request->jenisID)
                ->orderBy('created_at', 'desc')
                ->get(['perangkatID', 'nama_dokumen', 'file_path', 'tahun_ajaran', 'semester']);
            
            return response()->json(['files' => $files]);
        } else {
            $perangkat = PerangkatPembelajaran::with('jenisPerangkat')
                ->where('guru_mapelID', $guruMapelID)
                ->get();
            
            $jenisList = [];
            foreach ($perangkat as $p) {
                if (!isset($jenisList[$p->jenisID])) {
                    $jenisList[$p->jenisID] = [
                        'jenisID' => $p->jenisID,
                        'nama_jenis' => $p->jenisPerangkat->nama_jenis,
                        'total_file' => 0
                    ];
                }
                $jenisList[$p->jenisID]['total_file']++;
            }
            
            return response()->json([
                'guruMapelID' => $guruMapelID,
                'jenisList' => array_values($jenisList)
            ]);
        }
    }
}