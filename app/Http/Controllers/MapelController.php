<?php

namespace App\Http\Controllers;

use App\Models\Mapel;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $search = $request->get('search');
    
    $mapels = Mapel::when($search, function($query, $search) {
        return $query->where('nama_mapel', 'like', "%{$search}%");
    })->orderBy('created_at', 'desc')
      ->paginate(10);
    
    // Kalau AJAX request, return full view (kaya jabatan)
    if ($request->ajax()) {
        return view('mapel.index', compact('mapels'));
    }
    
    return view('mapel.index', compact('mapels'));
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mapel.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_mapel' => 'required|string|max:50|unique:mata_pelajaran,nama_mapel',
        ]);

        Mapel::create($validated);

        return redirect()->route('mapel.index')
                         ->with('success', 'Mata pelajaran "' . $request->nama_mapel . '" berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $mapel = Mapel::findOrFail($id);
        return view('mapel.edit', compact('mapel'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $mapel = Mapel::findOrFail($id);

        $validated = $request->validate([
            'nama_mapel' => 'required|string|max:50|unique:mata_pelajaran,nama_mapel,' . $id . ',mapelID',
        ]);

        $mapel->update($validated);

        return redirect()->route('mapel.index')
                         ->with('success', 'Mata pelajaran "' . $request->nama_mapel . '" berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $user = auth()->user();
    if ($user->role === 'admin') {
        abort(403, 'Admin tidak memiliki izin untuk menghapus data mata pelajaran');
    }
    
        $mapel = Mapel::findOrFail($id);
        $nama = $mapel->nama_mapel;
        $mapel->delete();

        return redirect()->route('mapel.index')
                         ->with('success', 'Mata pelajaran "' . $nama . '" berhasil dihapus');
    }
}