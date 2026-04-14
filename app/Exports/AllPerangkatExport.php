<?php

namespace App\Exports;

use App\Models\PerangkatPembelajaran;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Illuminate\Http\Request;

class AllPerangkatExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithEvents
{
    protected $request;
    protected $rowNumber = 0;

    public function __construct(Request $request = null)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $query = PerangkatPembelajaran::with([
            'guruMapel.karyawan', 
            'guruMapel.mataPelajaran', 
            'jenisPerangkat'
        ]);
        
        if ($this->request && $this->request->filled('jenisID')) {
            $query->where('jenisID', $this->request->jenisID);
        }
        if ($this->request && $this->request->filled('semester')) {
            $query->where('semester', $this->request->semester);
        }
        if ($this->request && $this->request->filled('status')) {
            $query->where('status', $this->request->status);
        }
        if ($this->request && $this->request->filled('search')) {
            $query->where('nama_dokumen', 'like', '%' . $this->request->search . '%');
        }
        
        return $query->get();
    }

    public function headings(): array
    {
        return ['No', 'Kode Arsip', 'Nama Dokumen', 'Jenis', 'Mapel', 'Kelas', 'Guru', 'Tahun', 'Semester', 'Status', 'Tanggal', 'Keterangan'];
    }

    public function map($item): array
    {
        $this->rowNumber++;
        
        $statusText = match($item->status) {
            'menunggu' => 'Menunggu',
            'perbaikan' => 'Perbaikan',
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
            $statusText,
            $item->created_at ? $item->created_at->format('d/m/Y') : '-',
            $item->keterangan ?? '-',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet;
                
                // JUDUL UTAMA
                $sheet->mergeCells('A1:L1');
                $sheet->setCellValue('A1', 'LAPORAN MANAJEMEN PERANGKAT PEMBELAJARAN');
                $sheet->getStyle('A1')->getFont()->setBold(true);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                
                // SUB JUDUL
                $sheet->mergeCells('A2:L2');
                $sheet->setCellValue('A2', 'SEMUA PERANGKAT PEMBELAJARAN');
                $sheet->getStyle('A2')->getFont()->setItalic(true);
                $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                
                // FILTER
                $filterText = '';
                if ($this->request && $this->request->filled('jenisID')) {
                    $jenis = \App\Models\JenisPerangkat::find($this->request->jenisID);
                    $filterText .= 'Jenis: ' . ($jenis ? $jenis->nama_jenis : '-');
                }
                if ($this->request && $this->request->filled('semester')) {
                    $filterText .= ($filterText ? ' | ' : '') . 'Semester: ' . $this->request->semester;
                }
                if ($this->request && $this->request->filled('status')) {
                    $filterText .= ($filterText ? ' | ' : '') . 'Status: ' . ucfirst($this->request->status);
                }
                if (empty($filterText)) {
                    $filterText = 'Semua Data';
                }
                
                $sheet->mergeCells('A3:L3');
                $sheet->setCellValue('A3', 'Filter: ' . $filterText);
                $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                
                // TANGGAL CETAK
                $sheet->mergeCells('A4:L4');
                $sheet->setCellValue('A4', 'Tanggal Cetak: ' . date('d/m/Y H:i:s'));
                $sheet->getStyle('A4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                
                // STATISTIK
                $perangkat = $this->collection();
                $total = $perangkat->count();
                $sheet->mergeCells('A5:L5');
                $sheet->setCellValue('A5', 'Total File: ' . $total . ' dokumen');
                $sheet->getStyle('A5')->getFont()->setBold(true);
                $sheet->getStyle('A5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                
                // HEADER TABEL (BARIS 7)
                $headerRow = 7;
                $sheet->setCellValue('A' . $headerRow, 'No');
                $sheet->setCellValue('B' . $headerRow, 'Kode Arsip');
                $sheet->setCellValue('C' . $headerRow, 'Nama Dokumen');
                $sheet->setCellValue('D' . $headerRow, 'Jenis');
                $sheet->setCellValue('E' . $headerRow, 'Mapel');
                $sheet->setCellValue('F' . $headerRow, 'Kelas');
                $sheet->setCellValue('G' . $headerRow, 'Guru');
                $sheet->setCellValue('H' . $headerRow, 'Tahun');
                $sheet->setCellValue('I' . $headerRow, 'Semester');
                $sheet->setCellValue('J' . $headerRow, 'Status');
                $sheet->setCellValue('K' . $headerRow, 'Tanggal');
                $sheet->setCellValue('L' . $headerRow, 'Keterangan');
                
                $sheet->getStyle('A' . $headerRow . ':L' . $headerRow)->getFont()->setBold(true);
                $sheet->getStyle('A' . $headerRow . ':L' . $headerRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('A' . $headerRow . ':L' . $headerRow)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
                $sheet->getStyle('A' . $headerRow . ':L' . $headerRow)->getFill()->getStartColor()->setRGB('1A56DB');
                $sheet->getStyle('A' . $headerRow . ':L' . $headerRow)->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_WHITE));
                
                // BORDER
                $lastRow = $sheet->getHighestRow();
                if ($lastRow >= $headerRow) {
                    $sheet->getStyle('A' . $headerRow . ':L' . $lastRow)->applyFromArray([
                        'borders' => [
                            'allBorders' => ['borderStyle' => Border::BORDER_THIN],
                        ],
                    ]);
                }
            },
        ];
    }
}