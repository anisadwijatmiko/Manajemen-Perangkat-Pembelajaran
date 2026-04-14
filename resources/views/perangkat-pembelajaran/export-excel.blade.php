{{-- resources/views/perangkat-pembelajaran/export-excel.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Perangkat Pembelajaran</title>
    <style>
        /* Style ini cuma buat tampilan kalo dibuka di browser */
        /* Kalo dibuka di Excel, bakal diabaikan */
        body {
            font-family: 'Calibri', 'Arial', sans-serif;
            margin: 20px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #999;
            padding: 6px 8px;
        }
        th {
            background: #1a56db;
            color: white;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Arsip</th>
                <th>Nama Dokumen</th>
                <th>Jenis Perangkat</th>
                <th>Mata Pelajaran</th>
                <th>Guru</th>
                <th>Tahun Ajaran</th>
                <th>Semester</th>
                <th>Tanggal Upload</th>
                <th>Status</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($perangkat as $index => $item)
            <tr>
                <td align="center">{{ $index + 1 }}</td>
                <td>{{ $item->kode_arsip ?? '-' }}</td>
                <td>{{ $item->nama_dokumen }}</td>
                <td>{{ $item->jenisPerangkat->nama_jenis ?? '-' }}</td>
                <td>{{ $item->guruMapel->mataPelajaran->nama_mapel ?? '-' }}</td>
                <td>{{ $item->guruMapel->karyawan->nama_karyawan ?? '-' }}</td>
                <td align="center">{{ $item->tahun_ajaran }}</td>
                <td align="center">{{ $item->semester }}</td>
                <td align="center">{{ $item->created_at->format('d/m/Y') }}</td>
                <td align="center">{{ ucfirst($item->status) }}</td>
                <td>{{ $item->keterangan ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>