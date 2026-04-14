<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class JenisPerangkatExport implements FromArray, WithHeadings, ShouldAutoSize, WithEvents
{
    protected $jenis;
    protected $data;
    protected $request;

    public function __construct($jenis, $data, $request)
    {
        $this->jenis = $jenis;
        $this->data = $data;
        $this->request = $request;
    }

    public function array(): array
    {
        $rows = [];
        $no = 1;
        
        foreach ($this->data as $item) {
            $rows[] = [
                $no++,
                $item->mataPelajaran->nama_mapel ?? '-',
                $item->karyawan->nama_karyawan ?? '-',
                $item->kelas ?? '-',
                $item->perangkat_count ?? 0,
            ];
        }
        
        return $rows;
    }

    public function headings(): array
    {
        return ['No', 'Mata Pelajaran', 'Guru Pengampu', 'Kelas', 'Jumlah File'];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet;
                
                // JUDUL UTAMA
                $sheet->mergeCells('A1:E1');
                $sheet->setCellValue('A1', 'LAPORAN MANAJEMEN PERANGKAT PEMBELAJARAN');
                $sheet->getStyle('A1')->getFont()->setBold(true);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                
                // SUB JUDUL
                $sheet->mergeCells('A2:E2');
                $sheet->setCellValue('A2', strtoupper($this->jenis->nama_jenis));
                $sheet->getStyle('A2')->getFont()->setBold(true);
                $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                
                // INFO FILTER
                $filterText = '';
                if ($this->request->filled('guru_id')) {
                    $guru = \App\Models\Karyawan::find($this->request->guru_id);
                    $filterText .= 'Guru: ' . ($guru ? $guru->nama_karyawan : '-');
                }
                if ($this->request->filled('status')) {
                    $filterText .= ($filterText ? ' | ' : '') . 'Status: ' . ucfirst($this->request->status);
                }
                if ($this->request->filled('semester')) {
                    $filterText .= ($filterText ? ' | ' : '') . 'Semester: ' . $this->request->semester;
                }
                if ($this->request->filled('kelas')) {
                    $filterText .= ($filterText ? ' | ' : '') . 'Kelas: ' . $this->request->kelas;
                }
                if (empty($filterText)) {
                    $filterText = 'Semua Data';
                }
                
                $sheet->mergeCells('A3:E3');
                $sheet->setCellValue('A3', 'Filter: ' . $filterText);
                $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                
                // TANGGAL CETAK
                $sheet->mergeCells('A4:E4');
                $sheet->setCellValue('A4', 'Tanggal Cetak: ' . date('d/m/Y H:i:s'));
                $sheet->getStyle('A4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                
                // STATISTIK
                $totalFiles = collect($this->data)->sum('perangkat_count');
                $totalGuru = $this->data->count();
                $sheet->mergeCells('A5:E5');
                $sheet->setCellValue('A5', "Total: {$totalGuru} Guru/Mapel | {$totalFiles} File Perangkat");
                $sheet->getStyle('A5')->getFont()->setBold(true);
                $sheet->getStyle('A5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                
                // HEADER TABEL (BARIS 7)
                $headerRow = 7;
                $sheet->setCellValue('A' . $headerRow, 'No');
                $sheet->setCellValue('B' . $headerRow, 'Mata Pelajaran');
                $sheet->setCellValue('C' . $headerRow, 'Guru Pengampu');
                $sheet->setCellValue('D' . $headerRow, 'Kelas');
                $sheet->setCellValue('E' . $headerRow, 'Jumlah File');
                
                $sheet->getStyle('A' . $headerRow . ':E' . $headerRow)->getFont()->setBold(true);
                $sheet->getStyle('A' . $headerRow . ':E' . $headerRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('A' . $headerRow . ':E' . $headerRow)->getFill()->setFillType(Fill::FILL_SOLID);
                $sheet->getStyle('A' . $headerRow . ':E' . $headerRow)->getFill()->getStartColor()->setRGB('1A56DB');
                $sheet->getStyle('A' . $headerRow . ':E' . $headerRow)->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_WHITE));
                
                // DATA DIMULAI DARI BARIS 8
                $startDataRow = $headerRow + 1;
                $dataArray = $this->array();
                
                foreach ($dataArray as $index => $row) {
                    $currentRow = $startDataRow + $index;
                    $sheet->setCellValue('A' . $currentRow, $row[0]);
                    $sheet->setCellValue('B' . $currentRow, $row[1]);
                    $sheet->setCellValue('C' . $currentRow, $row[2]);
                    $sheet->setCellValue('D' . $currentRow, $row[3]);
                    $sheet->setCellValue('E' . $currentRow, $row[4]);
                }
                
                // BORDER TABEL
                $lastRow = $sheet->getHighestRow();
                if ($lastRow >= $headerRow) {
                    $sheet->getStyle('A' . $headerRow . ':E' . $lastRow)->applyFromArray([
                        'borders' => [
                            'allBorders' => ['borderStyle' => Border::BORDER_THIN],
                        ],
                    ]);
                }
                
                // WARNA BARIS GANJIL
                for ($i = $startDataRow; $i <= $lastRow; $i++) {
                    if (($i - $startDataRow) % 2 == 0) {
                        $sheet->getStyle('A' . $i . ':E' . $i)->applyFromArray([
                            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F8FAFC']],
                        ]);
                    }
                }
                
                // LEBAR KOLOM
                $sheet->getColumnDimension('A')->setWidth(6);
                $sheet->getColumnDimension('B')->setWidth(35);
                $sheet->getColumnDimension('C')->setWidth(35);
                $sheet->getColumnDimension('D')->setWidth(15);
                $sheet->getColumnDimension('E')->setWidth(15);
            },
        ];
    }
}