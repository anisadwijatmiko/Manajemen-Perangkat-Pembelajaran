<?php

namespace App\Traits;

use App\Helpers\LogAktivitasHelper;
use App\Models\JenisPerangkat;
use App\Models\GuruMapel;
use App\Models\Karyawan;
use App\Exports\PerangkatExport;
use App\Exports\AllPerangkatExport;
use App\Exports\JenisPerangkatExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

trait ExportTrait
{
    protected function logExport($jenis, $guruMapel = null, $request, $format)
    {
        $target = 'Export ' . $format . ' ';
        $target .= $jenis ? $jenis->nama_jenis : 'Semua Perangkat';
        if ($guruMapel) {
            $target .= ' - ' . $guruMapel->mataPelajaran->nama_mapel;
        }
        
        $filterText = '';
        if ($request->filled('guru_id')) $filterText .= 'Guru=' . $request->guru_id . ' | ';
        if ($request->filled('status')) $filterText .= 'Status=' . $request->status . ' | ';
        if ($request->filled('semester')) $filterText .= 'Semester=' . $request->semester . ' | ';
        if ($request->filled('kelas')) $filterText .= 'Kelas=' . $request->kelas . ' | ';
        if ($request->filled('jenisID')) $filterText .= 'Jenis=' . $request->jenisID . ' | ';
        $filterText = $filterText ?: 'Semua Data';
        
        LogAktivitasHelper::catat('EXPORT', 'perangkat', null, $target, $filterText);
    }
    
    protected function getGuruMapelData($jenisID, $guruMapelID, Request $request)
    {
        $query = GuruMapel::with(['mataPelajaran', 'karyawan'])
            ->withCount(['perangkat' => function($q) use ($jenisID, $request) {
                $q->where('jenisID', $jenisID);
                if ($request->filled('status')) $q->where('status', $request->status);
                if ($request->filled('semester')) $q->where('semester', $request->semester);
                if ($request->filled('tahun_ajaran')) $q->where('tahun_ajaran', $request->tahun_ajaran);
            }])
            ->whereHas('perangkat', fn($q) => $q->where('jenisID', $jenisID));
        
        if ($request->filled('guru_id')) $query->where('karyawanID', $request->guru_id);
        if ($request->filled('kelas')) $query->where('kelas', $request->kelas);
        
        return $query->get();
    }
    
    protected function generateFileName($base, $request)
    {
        $name = 'Laporan_' . $base;
        if ($request->filled('guru_id')) {
            $guru = Karyawan::find($request->guru_id);
            if ($guru) $name .= '_' . $guru->nama_karyawan;
        }
        if ($request->filled('status')) $name .= '_' . ucfirst($request->status);
        if ($request->filled('semester')) $name .= '_' . $request->semester;
        return $name . '_' . date('Ymd_His');
    }
    
    protected function exportByJenis($jenisID, Request $request, $type)
    {
        $jenis = JenisPerangkat::findOrFail($jenisID);
        $this->logExport($jenis, null, $request, $type);
        
        $data = $this->getGuruMapelData($jenisID, null, $request);
        $filename = $this->generateFileName($jenis->nama_jenis, $request);
        
        if ($type === 'Excel') {
            return Excel::download(new JenisPerangkatExport($jenis, $data, $request), $filename . '.xlsx');
        }
        
        $totalFiles = $data->sum('perangkat_count');
        $pdf = PDF::loadView('perangkat-pembelajaran.exports.export-by-jenis-pdf', compact('jenis', 'data', 'totalFiles', 'request'));
        $pdf->setPaper('a4', 'landscape');
        return $pdf->download($filename . '.pdf');
    }
    
    protected function exportAll($request, $type)
    {
        $this->logExport(null, null, $request, $type);
        $filename = 'Laporan_Semua_Perangkat_' . date('Ymd_His');
        
        if ($type === 'Excel') {
            return Excel::download(new AllPerangkatExport($request), $filename . '.xlsx');
        }
        
        $query = PerangkatPembelajaran::with(['guruMapel.karyawan', 'guruMapel.mataPelajaran', 'jenisPerangkat']);
        if ($request->search) $query->where('nama_dokumen', 'like', '%' . $request->search . '%');
        if ($request->semester) $query->where('semester', $request->semester);
        if ($request->status) $query->where('status', $request->status);
        
        $perangkat = $query->get();
        $pdf = PDF::loadView('perangkat-pembelajaran.export-all-pdf', compact('perangkat', 'total'));
        $pdf->setPaper('a4', 'landscape');
        return $pdf->download($filename . '.pdf');
    }
    
    protected function exportPerMapel($jenisID, $guruMapelID, Request $request, $type)
    {
        $jenis = JenisPerangkat::findOrFail($jenisID);
        $guruMapel = GuruMapel::with(['karyawan', 'mataPelajaran'])->findOrFail($guruMapelID);
        $this->logExport($jenis, $guruMapel, $request, $type);
        
        $query = PerangkatPembelajaran::with(['guruMapel.mataPelajaran', 'guruMapel.karyawan', 'jenisPerangkat'])
            ->where('jenisID', $jenisID)
            ->where('guru_mapelID', $guruMapelID);
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(fn($q) => $q->where('nama_dokumen', 'like', "%{$search}%")->orWhere('tahun_ajaran', 'like', "%{$search}%"));
        }
        if ($request->filled('semester')) $query->where('semester', $request->semester);
        if ($request->filled('status')) $query->where('status', $request->status);
        
        $perangkat = $query->get();
        $filename = 'Laporan_' . $jenis->nama_jenis . '_' . $guruMapel->mataPelajaran->nama_mapel . '_' . date('Ymd_His');
        
        if ($type === 'Excel') {
            return Excel::download(new PerangkatExport($jenisID, $guruMapelID, $request), $filename . '.xlsx');
        }
        
        $pdf = PDF::loadView('perangkat-pembelajaran.export-pdf', compact('perangkat', 'jenis', 'guruMapel'));
        return $pdf->download($filename . '.pdf');
    }
}