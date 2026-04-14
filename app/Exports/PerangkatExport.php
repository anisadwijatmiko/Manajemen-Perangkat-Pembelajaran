<?php

namespace App\Exports;

use App\Models\PerangkatPembelajaran;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithProperties;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Illuminate\Http\Request;

class PerangkatExport implements 
    FromCollection, 
    WithHeadings, 
    WithMapping, 
    WithStyles, 
    ShouldAutoSize, 
    WithTitle, 
    WithProperties,
    WithEvents
{
    protected $jenisID;
    protected $guruMapelID;
    protected $request;
    protected $rowNumber = 0;

    public function __construct($jenisID, $guruMapelID, Request $request = null)
    {
        $this->jenisID = $jenisID;
        $this->guruMapelID = $guruMapelID;
        $this->request = $request;
    }

    public function collection()
    {
        $query = PerangkatPembelajaran::with([
            'guruMapel.karyawan', 
            'guruMapel.mataPelajaran', 
            'jenisPerangkat'
        ])
        ->where('jenisID', $this->jenisID)
        ->where('guru_mapelID', $this->guruMapelID);
        
        if ($this->request && $this->request->filled('search')) {
            $query->where(function($q) {
                $q->where('nama_dokumen', 'like', '%' . $this->request->search . '%')
                  ->orWhere('tahun_ajaran', 'like', '%' . $this->request->search . '%');
            });
        }
        if ($this->request && $this->request->filled('semester')) {
            $query->where('semester', $this->request->semester);
        }
        if ($this->request && $this->request->filled('status')) {
            $query->where('status', $this->request->status);
        }
        
        return $query->get();
    }

    public function headings(): array
    {
        return [
            'No', 'Kode Arsip', 'Nama Dokumen', 'Jenis Perangkat',
            'Mata Pelajaran', 'Kelas', 'Guru Pengampu', 'Tahun Ajaran',
            'Semester', 'Tanggal Upload', 'Status', 'Keterangan'
        ];
    }

    public function map($item): array
    {
        $this->rowNumber++;
        
        $statusText = match($item->status) {
            'menunggu' => 'Menunggu Verifikasi',
            'perbaikan' => 'Perlu Perbaikan',
            'disetujui' => 'Disetujui',
            default => ucfirst($item->status)
        };
        
        return [
            $this->rowNumber,
            $item->kode_arsip ?? '-',
            $item->nama_dokumen,
            $item->jenisPerangkat->nama_jenis ?? '-',
            $item->guruMapel->mataPelajaran->nama_mapel ?? '-',
            $item->guruMapel->kelas ?? '-',
            $item->guruMapel->karyawan->nama_karyawan ?? '-',
            $item->tahun_ajaran,
            $item->semester,
            $item->created_at ? $item->created_at->format('d/m/Y H:i') : '-',
            $statusText,
            $item->keterangan ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $headerRow = 10;
        
        $sheet->getStyle('A' . $headerRow . ':L' . $headerRow)->applyFromArray([
            'font' => ['bold' => true, 'size' => 11, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1A56DB']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle('A' . $headerRow . ':L' . $lastRow)->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);
        
        for ($i = $headerRow + 1; $i <= $lastRow; $i++) {
            if ($i % 2 == 0) {
                $sheet->getStyle('A' . $i . ':L' . $i)->applyFromArray([
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F3F4F6']],
                ]);
            }
        }
        
        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet;
                $jenis = \App\Models\JenisPerangkat::find($this->jenisID);
                $guruMapel = \App\Models\GuruMapel::with(['karyawan', 'mataPelajaran'])->find($this->guruMapelID);
                
                // JUDUL UTAMA
                $sheet->mergeCells('A1:L1');
                $sheet->setCellValue('A1', 'LAPORAN MANAJEMEN PERANGKAT PEMBELAJARAN');
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 16],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
                ]);
                
                // SUB JUDUL
                $sheet->mergeCells('A2:L2');
                $sheet->setCellValue('A2', 'DETAIL PERANGKAT PEMBELAJARAN');
                $sheet->getStyle('A2')->applyFromArray([
                    'font' => ['italic' => true, 'size' => 11],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
                ]);
                
                // INFO MAPEL
                $sheet->mergeCells('A4:L4');
                $infoText = 'Mata Pelajaran: ' . ($guruMapel->mataPelajaran->nama_mapel ?? '-') . 
                            ' | Kelas: ' . ($guruMapel->kelas ?? '-') .
                            ' | Guru: ' . ($guruMapel->karyawan->nama_karyawan ?? '-') .
                            ' | Jenis: ' . ($jenis->nama_jenis ?? '-');
                $sheet->setCellValue('A4', $infoText);
                $sheet->getStyle('A4')->applyFromArray([
                    'font' => ['size' => 10],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT]
                ]);
                
                // INFO FILTER
                $filterText = '';
                if ($this->request && $this->request->filled('semester')) {
                    $filterText .= 'Semester: ' . $this->request->semester . ' | ';
                }
                if ($this->request && $this->request->filled('status')) {
                    $filterText .= 'Status: ' . ucfirst($this->request->status) . ' | ';
                }
                $filterText .= 'Tanggal: ' . date('d/m/Y H:i:s');
                
                $sheet->mergeCells('A5:L5');
                $sheet->setCellValue('A5', $filterText);
                $sheet->getStyle('A5')->applyFromArray([
                    'font' => ['italic' => true, 'size' => 9],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT]
                ]);
                
                // STATISTIK
                $perangkat = $this->collection();
                $sheet->mergeCells('A7:L7');
                $sheet->setCellValue('A7', '📊 STATISTIK: Total ' . $perangkat->count() . ' file perangkat pembelajaran');
                $sheet->getStyle('A7')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 10],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E5E7EB']]
                ]);
            }
        ];
    }

    public function title(): string
    {
        $jenis = \App\Models\JenisPerangkat::find($this->jenisID);
        return substr($jenis->nama_jenis ?? 'Perangkat', 0, 31);
    }
    
    public function properties(): array
    {
        return [
            'creator' => 'Sistem Manajemen Perangkat Pembelajaran',
            'company' => 'Sistem Manajemen Perangkat Pembelajaran',
        ];
    }
}