<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\User;
use App\Models\Jabatan;
use App\Models\Provinsi;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\Desa;
use App\Mail\KredensialLoginKaryawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class KaryawanController extends Controller
{
    /**
     * Menampilkan daftar karyawan
     */
    public function index(Request $request)
{
    $query = Karyawan::with(['jabatan', 'user']);
    
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('nama_karyawan', 'like', "%{$search}%")
              ->orWhere('nip', 'like', "%{$search}%");
        });
    }
    
    $karyawans = $query->orderBy('created_at', 'desc')->paginate(10);
    
    // CEK APAKAH REQUEST DARI AJAX
    if ($request->ajax()) {
        // KIRIM CUMA PARTIAL TABLE (BUKAN FULL HALAMAN)
        return view('karyawan.partials.table-body', compact('karyawans'));
    }
    
    return view('karyawan.index', compact('karyawans'));
}

    /**
     * Menampilkan form tambah karyawan
     */
    public function create()
    {
        $jabatan = Jabatan::all();
        $provinsi = Provinsi::all();
        
        return view('karyawan.create', compact('jabatan', 'provinsi'));
    }

    /**
     * Menyimpan data karyawan baru
     */
    public function store(Request $request)
{
    // Debug: Lihat data yang dikirim
    \Log::info('========== CREATE KARYAWAN START ==========');
    \Log::info('Raw Request Data:', $request->all());
    
    // HAPUS validasi password dari request
    $userValidated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        // 'password' => 'required|min:6', // HAPUS BARIS INI!
    ]);

    // Validasi SESUAI FORM
    $karyawanValidated = $request->validate([
        'nip' => 'required|unique:karyawan,nip',
        'nama_karyawan' => 'required|string|max:50',
        'jenis_kelamin' => 'required|in:laki_laki,perempuan',
        'jabatanID' => 'required|exists:jabatan,jabatanID',
        'tempat_lahir' => 'nullable|string|max:50',
        'tanggal_lahir' => 'nullable|date',
        'alamat' => 'nullable|string|max:255',
        'provinsi_id' => 'nullable|exists:provinsi,provinsiID',
        'kabupaten_id' => 'nullable|exists:kabupaten,kabupatenID',
        'kecamatan_id' => 'nullable|exists:kecamatan,kecamatanID',
        'desa_id' => 'nullable|exists:desa,desaID',
        'kode_pos' => 'nullable|string|max:10'
    ]);

    \Log::info('Validated Data - User:', $userValidated);
    \Log::info('Validated Data - Karyawan:', $karyawanValidated);

    // GENERATE PASSWORD RANDOM
    $plainPassword = Str::random(8); // ATAU: $plainPassword = '12345678'; (kalau mau tetap default)
    \Log::info('Generated Password:', ['plain' => $plainPassword]);
    
    \DB::beginTransaction();

    try {
        // 1. Buat user - HASH password untuk database
        $user = User::create([
            'name' => $userValidated['name'],
            'email' => $userValidated['email'],
            'password' => Hash::make($plainPassword), // PAKAI PASSWORD RANDOM YANG DI-HASH
        ]);

        \Log::info('User created with ID:', ['user_id' => $user->id]);

        // 2. Mapping data untuk database
        $karyawanData = [
            'nip' => $karyawanValidated['nip'],
            'nama_karyawan' => $karyawanValidated['nama_karyawan'],
            'jenis_kelamin' => $karyawanValidated['jenis_kelamin'],
            'jabatanID' => $karyawanValidated['jabatanID'],
            'tempat_lahir' => $karyawanValidated['tempat_lahir'] ?? null,
            'tanggal_lahir' => $karyawanValidated['tanggal_lahir'] ?? null,
            'alamat' => $karyawanValidated['alamat'] ?? null,
            'user_id' => $user->id,
            'kode_pos' => $karyawanValidated['kode_pos'] ?? null,
            'provinsiID' => $karyawanValidated['provinsi_id'] ?? null,
            'kabupatenID' => $karyawanValidated['kabupaten_id'] ?? null,
            'kecamatanID' => $karyawanValidated['kecamatan_id'] ?? null,
            'desaID' => $karyawanValidated['desa_id'] ?? null,
        ];

        \Log::info('Mapped Karyawan Data for DB:', $karyawanData);

        // 3. Buat karyawan
        $karyawan = Karyawan::create($karyawanData);
        \Log::info('Karyawan created with ID:', ['karyawanID' => $karyawan->karyawanID]);

        // 4. Commit transaction
        \DB::commit();

        // 5. Kirim email dengan PLAIN PASSWORD (bukan hash)
        try {
            Mail::to($user->email)->send(new KredensialLoginKaryawan($karyawan, $plainPassword));
            $emailStatus = ' dan email login telah dikirim';
            \Log::info('Email sent to:', ['email' => $user->email, 'password' => $plainPassword]);
        } catch (\Exception $emailError) {
            \Log::error('Gagal mengirim email: ' . $emailError->getMessage());
            $emailStatus = ' (email gagal dikirim). Password: ' . $plainPassword;
        }

        \Log::info('========== CREATE KARYAWAN SUCCESS ==========');

        return redirect()->route('karyawan.index')
            ->with('success', 'Karyawan berhasil ditambahkan' . $emailStatus);

    } catch (\Exception $e) {
        \DB::rollBack();
        
        \Log::error('========== CREATE KARYAWAN ERROR ==========');
        \Log::error('Error Message: ' . $e->getMessage());
        \Log::error('Error Trace: ' . $e->getTraceAsString());
        
        if (isset($user)) {
            try {
                if (isset($user->id)) {
                    User::where('id', $user->id)->delete();
                }
            } catch (\Exception $deleteError) {
                \Log::error('Failed to delete user: ' . $deleteError->getMessage());
            }
        }
        
        return back()->withInput()
            ->with('error', 'Gagal menambahkan karyawan: ' . $e->getMessage());
    }
}

        /**
 * Display the specified resource.
 */
public function show($id)
{
    $karyawan = Karyawan::with([
        'user',
        'jabatan', 
        'provinsi', 
        'kabupaten', 
        'kecamatan', 
        'desa'
    ])->findOrFail($id);
    
    return view('karyawan.show', compact('karyawan'));
}

  /**
 * Menampilkan form edit karyawan
 */
public function edit($id)
{
    // LOAD SEMUA RELASI YANG DIBUTUHKAN
    $karyawan = Karyawan::with([
        'user', 
        'jabatan', 
        'provinsi', 
        'kabupaten', 
        'kecamatan', 
        'desa'
    ])->findOrFail($id);
    
    $jabatan = Jabatan::all();
    $provinsi = Provinsi::all();
    
    // DEBUG: Cek apakah data kecamatan & desa ke-load
    \Log::info('Edit Karyawan - Data Loaded:', [
        'provinsi' => $karyawan->provinsi ? $karyawan->provinsi->nama_provinsi : null,
        'kabupaten' => $karyawan->kabupaten ? $karyawan->kabupaten->nama_kabupaten : null,
        'kecamatan' => $karyawan->kecamatan ? $karyawan->kecamatan->nama_kecamatan : null,
        'desa' => $karyawan->desa ? $karyawan->desa->nama_desa : null,
        'kode_pos' => $karyawan->kode_pos,
    ]);
    
    return view('karyawan.edit', compact('karyawan', 'jabatan', 'provinsi'));
}

    /**
     * Memperbarui data karyawan
     */
public function update(Request $request, $id)
{
    $karyawan = Karyawan::with('user')->findOrFail($id);
    
    \Log::info('========== UPDATE KARYAWAN START ==========');
    \Log::info('Karyawan ID:', ['id' => $id]);
    \Log::info('Request Data:', $request->all());

    // Validasi untuk user
    $userValidated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $karyawan->user_id,
        'password' => 'nullable|min:6',
    ]);

    // **PERUBAHAN: Validasi SESUAI FORM EDIT (tanpa underscore)**
    $karyawanValidated = $request->validate([
        'nip' => 'required|unique:karyawan,nip,' . $id . ',karyawanID',
        'nama_karyawan' => 'required|string|max:50',
        'jenis_kelamin' => 'required|in:laki_laki,perempuan',
        'jabatanID' => 'required|exists:jabatan,jabatanID',
        'tempat_lahir' => 'nullable|string|max:50',
        'tanggal_lahir' => 'nullable|date',
        'alamat' => 'nullable|string|max:255',
        'provinsiID' => 'nullable|exists:provinsi,provinsiID',
        'kabupatenID' => 'nullable|exists:kabupaten,kabupatenID',
        'kecamatanID' => 'nullable|exists:kecamatan,kecamatanID',
        'desaID' => 'nullable|exists:desa,desaID',
        'kode_pos' => 'nullable|string|max:10'
    ]);

    \Log::info('Validated Update Data - Karyawan:', $karyawanValidated);

    try {
        // 1. Update user
        if (!empty($userValidated['password'])) {
            $userValidated['password'] = Hash::make($userValidated['password']);
        } else {
            unset($userValidated['password']);
        }
        
        $karyawan->user->update($userValidated);
        \Log::info('User updated:', ['user_id' => $karyawan->user_id]);

        // 2. Update karyawan - langsung pakai $karyawanValidated karena sudah sesuai
        $karyawan->update($karyawanValidated);
        \Log::info('Karyawan updated:', ['karyawanID' => $karyawan->karyawanID]);

        \Log::info('========== UPDATE KARYAWAN SUCCESS ==========');

        return redirect()->route('karyawan.index')
            ->with('success', 'Data karyawan berhasil diperbarui');

    } catch (\Exception $e) {
        \Log::error('========== UPDATE KARYAWAN ERROR ==========');
        \Log::error('Error Message: ' . $e->getMessage());
        \Log::error('Error Trace: ' . $e->getTraceAsString());
        
        return back()->withInput()
            ->with('error', 'Gagal memperbarui karyawan: ' . $e->getMessage());
    }
}

    /**
 * Menghapus data karyawan
 */
public function destroy($id)
{
    // 🔥 TAMBAHKAN INI DI AWAL
    $user = auth()->user();
    if ($user->role === 'admin') {
        if (request()->ajax()) {
            return response()->json(['success' => false, 'message' => 'Admin tidak memiliki izin untuk menghapus karyawan'], 403);
        }
        abort(403, 'Admin tidak memiliki izin untuk menghapus data karyawan');
    }
    
    $karyawan = Karyawan::with('user')->findOrFail($id);
    
    try {
        // Hapus karyawan terlebih dahulu
        $karyawan->delete();
        
        // Hapus user
        $karyawan->user->delete();

        return redirect()->route('karyawan.index')
            ->with('success', 'Karyawan berhasil dihapus');

    } catch (\Exception $e) {
        return back()->with('error', 'Gagal menghapus karyawan: ' . $e->getMessage());
    }
}

    /**
     * Kirim ulang kredensial login ke email karyawan
     */
    public function kirimUlangKredensial($id)
    {
        try {
            $karyawan = Karyawan::with('user')->findOrFail($id);
            
            // Generate password baru
            $passwordBaru = Str::random(8);
            
            // Update password user
            $karyawan->user->update([
                'password' => Hash::make($passwordBaru)
            ]);
            
            // Kirim email dengan password baru
            try {
                Mail::to($karyawan->user->email)->send(new KredensialLoginKaryawan($karyawan, $passwordBaru));
                
                return back()->with('success', 'Kredensial login berhasil dikirim ulang ke email karyawan');
                
            } catch (\Exception $emailError) {
                \Log::error('Gagal mengirim email: ' . $emailError->getMessage());
                return back()->with('warning', 'Password berhasil direset tetapi email gagal dikirim: ' . $emailError->getMessage());
            }
            
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengirim ulang kredensial: ' . $e->getMessage());
        }
    }

    /**
     * Reset password karyawan
     */
    /**
 * Reset password karyawan
 */
        public function resetPassword($id)
        {
            try {
                $karyawan = Karyawan::with('user')->findOrFail($id);
                
                // Generate password baru (plain text untuk email)
                $passwordBaru = Str::random(8); // ATAU default: '12345678'
                
                // Update password user - HASH untuk database
                $karyawan->user->update([
                    'password' => Hash::make($passwordBaru) // <-- DI-HASH UNTUK DB
                ]);
                
                // Kirim email dengan PLAIN PASSWORD
                try {
                    Mail::to($karyawan->user->email)->send(new KredensialLoginKaryawan($karyawan, $passwordBaru)); // <-- PAKAI PLAIN
                    
                    return back()->with('success', 'Password berhasil direset dan dikirim ke email karyawan');
                    
                } catch (\Exception $emailError) {
                    \Log::error('Gagal mengirim email: ' . $emailError->getMessage());
                    return back()->with('warning', 'Password berhasil direset (Password baru: ' . $passwordBaru . ') tetapi email gagal dikirim');
                }
                
            } catch (\Exception $e) {
                return back()->with('error', 'Gagal reset password: ' . $e->getMessage());
            }
        }
}