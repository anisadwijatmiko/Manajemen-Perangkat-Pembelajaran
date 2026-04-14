<?php

namespace App\Http\Controllers;

use App\Models\JenisPerangkat;
use Illuminate\Http\Request;

class JenisPerangkatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $query = JenisPerangkat::query();
    
    if ($request->filled('search')) {
        $query->where('nama_jenis', 'like', '%' . $request->search . '%');
    }
    
    $jenisPerangkat = $query->orderBy('created_at', 'desc')->paginate(10);
    
    if ($request->ajax()) {
        return view('jenis-perangkat.index', compact('jenisPerangkat'));
    }
    
    return view('jenis-perangkat.index', compact('jenisPerangkat'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('jenis-perangkat.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_jenis' => 'required|string|max:20|unique:jenis_perangkat,nama_jenis',
        ]);

        JenisPerangkat::create($validated);

        return redirect()->route('jenisperangkat.index')
                         ->with('success', 'Jenis perangkat "' . $request->nama_jenis . '" berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $jenisPerangkat = JenisPerangkat::findOrFail($id);
        return view('jenis-perangkat.edit', compact('jenisPerangkat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $jenisPerangkat = JenisPerangkat::findOrFail($id);

        $validated = $request->validate([
            'nama_jenis' => 'required|string|max:20|unique:jenis_perangkat,nama_jenis,' . $id . ',jenisID',
        ]);

        $jenisPerangkat->update($validated);

        return redirect()->route('jenisperangkat.index')
                         ->with('success', 'Jenis perangkat "' . $request->nama_jenis . '" berhasil diperbarui');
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
    
        $jenisPerangkat = JenisPerangkat::findOrFail($id);
        $nama = $jenisPerangkat->nama_jenis;
        $jenisPerangkat->delete();

        return redirect()->route('jenisperangkat.index')
                         ->with('success', 'Jenis perangkat "' . $nama . '" berhasil dihapus');
    }
}