<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use Illuminate\Http\Request;

class JabatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {   
    $query = Jabatan::query();
    
    if ($request->filled('search')) {
        $query->where('nama_jabatan', 'like', '%' . $request->search . '%');
    }
    
    $jabatans = $query->orderBy('created_at', 'desc')->paginate(10);
    
    // Kalau AJAX request, return full view (biar pagination ikut)
    if ($request->ajax()) {
        return view('jabatan.index', compact('jabatans'));
    }
    
    return view('jabatan.index', compact('jabatans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('jabatan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_jabatan' => 'required|max:50|unique:jabatan,nama_jabatan',
        ], [
            'nama_jabatan.required' => 'Nama jabatan wajib diisi.',
            'nama_jabatan.max' => 'Nama jabatan maksimal 50 karakter.',
            'nama_jabatan.unique' => 'Nama jabatan sudah ada. Silakan gunakan nama lain.',
        ]);

        Jabatan::create([
            'nama_jabatan' => $request->nama_jabatan,
        ]);

        return redirect()->route('jabatan.index')
                         ->with('success', 'Jabatan berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $jabatan = Jabatan::findOrFail($id);
        return view('jabatan.edit', compact('jabatan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_jabatan' => 'required|max:50|unique:jabatan,nama_jabatan,' . $id . ',jabatanID',
        ], [
            'nama_jabatan.required' => 'Nama jabatan wajib diisi.',
            'nama_jabatan.max' => 'Nama jabatan maksimal 50 karakter.',
            'nama_jabatan.unique' => 'Nama jabatan sudah ada. Silakan gunakan nama lain.',
        ]);

        $jabatan = Jabatan::findOrFail($id);
        $jabatan->update([
            'nama_jabatan' => $request->nama_jabatan,
        ]);

        return redirect()->route('jabatan.index')
                         ->with('success', 'Jabatan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = auth()->user();
    if ($user->role === 'admin') {
        abort(403, 'Admin tidak memiliki izin untuk menghapus data jabatan');
    }
    
        $jabatan = Jabatan::findOrFail($id);
        $jabatan->delete();
        
        return redirect()->route('jabatan.index')
                         ->with('success', 'Jabatan berhasil dihapus!');
    }
}