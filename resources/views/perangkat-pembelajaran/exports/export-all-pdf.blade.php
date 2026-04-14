<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Semua Perangkat Pembelajaran</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Arial', 'Helvetica', sans-serif;
            font-size: 11px;
            line-height: 1.5;
            color: #333;
            padding: 20px;
        }
        
        /* Header Utama */
        .main-header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid #1a56db;
        }
        .main-header h1 {
            font-size: 22px;
            color: #1a56db;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .main-header h3 {
            font-size: 14px;
            color: #555;
            font-weight: normal;
            margin-bottom: 10px;
        }
        .main-header p {
            font-size: 11px;
            color: #777;
        }
        
        /* Info Cards */
        .info-cards {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            page-break-inside: avoid;
        }
        .card {
            flex: 1;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px;
            text-align: center;
        }
        .card-label {
            font-size: 10px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }
        .card-value {
            font-size: 20px;
            font-weight: bold;
            color: #1e293b;
        }
        .card-unit {
            font-size: 10px;
            color: #64748b;
        }
        
        /* Filter Info */
        .filter-info {
            background: #f1f5f9;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 10px;
            color: #475569;
        }
        .filter-info strong {
            color: #1e293b;
        }
        
        /* Tabel */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 10px;
        }
        .data-table th {
            background: #1a56db;
            color: white;
            padding: 10px 8px;
            text-align: left;
            font-weight: 600;
            font-size: 10px;
        }
        .data-table td {
            border: 1px solid #e2e8f0;
            padding: 8px;
            vertical-align: top;
        }
        .data-table tr:nth-child(even) {
            background: #f8fafc;
        }
        .data-table tr:hover {
            background: #f1f5f9;
        }
        
        /* Badge Status */
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: 600;
            text-align: center;
            min-width: 65px;
        }
        .badge-success {
            background: #d1fae5;
            color: #065f46;
        }
        .badge-warning {
            background: #fed7aa;
            color: #92400e;
        }
        .badge-danger {
            background: #fee2e2;
            color: #991b1b;
        }
        .badge-info {
            background: #dbeafe;
            color: #1e40af;
        }
        
        /* Footer */
        .footer {
            margin-top: 25px;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 9px;
            color: #94a3b8;
        }
        .footer p {
            margin: 3px 0;
        }
        
        /* Page Break */
        .page-break {
            page-break-before: always;
        }
        
        /* Ringkasan */
        .summary {
            margin-top: 20px;
            padding: 10px;
            background: #fefce8;
            border-left: 3px solid #eab308;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="main-header">
        <h1>📋 LAPORAN PERANGKAT PEMBELAJARAN</h1>
        <h3>Data Seluruh Perangkat Pembelajaran</h3>
        <p>Dicetak: {{ date('d/m/Y H:i:s') }} | {{ date('l, d F Y') }}</p>
    </div>

    <div class="info-cards">
        <div class="card">
            <div class="card-label">TOTAL PERANGKAT</div>
            <div class="card-value">{{ number_format($total, 0, ',', '.') }}</div>
            <div class="card-unit">dokumen</div>
        </div>
        <div class="card">
            <div class="card-label">GURU PENGAJAR</div>
            <div class="card-value">{{ $perangkat->unique('guru_mapelID')->count() }}</div>
            <div class="card-unit">orang</div>
        </div>
        <div class="card">
            <div class="card-label">MATA PELAJARAN</div>
            <div class="card-value">{{ $perangkat->unique('guru_mapelID')->count() }}</div>
            <div class="card-unit">mapel</div>
        </div>
    </div>

    @php
        $statusCounts = [
            'disetujui' => $perangkat->where('status', 'disetujui')->count(),
            'menunggu' => $perangkat->where('status', 'menunggu')->count(),
            'perbaikan' => $perangkat->where('status', 'perbaikan')->count(),
        ];
    @endphp

    <div class="filter-info">
        <strong>📊 Statistik Status:</strong> 
        ✅ Disetujui: {{ $statusCounts['disetujui'] }} | 
        ⏳ Menunggu: {{ $statusCounts['menunggu'] }} | 
        🔧 Perbaikan: {{ $statusCounts['perbaikan'] }}
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="10%">Kode Arsip</th>
                <th width="15%">Nama Dokumen</th>
                <th width="12%">Guru</th>
                <th width="12%">Mata Pelajaran</th>
                <th width="12%">Jenis Perangkat</th>
                <th width="8%">Tahun</th>
                <th width="8%">Semester</th>
                <th width="8%">Status</th>
                <th width="10%">Tgl Upload</th>
            </tr>
        </thead>
        <tbody>
            @foreach($perangkat as $index => $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><strong>{{ $item->kode_arsip ?? '-' }}</strong></td>
                <td>{{ Str::limit($item->nama_dokumen, 35) }}</td>
                <td>{{ $item->guruMapel->karyawan->nama_karyawan ?? '-' }}</td>
                <td>{{ $item->guruMapel->mataPelajaran->nama_mapel ?? '-' }}</td>
                <td>{{ $item->jenisPerangkat->nama_jenis ?? '-' }}</td>
                <td>{{ $item->tahun_ajaran }}</td>
                <td>{{ $item->semester }}</td>
                <td>
                    @php
                        $badgeClass = match($item->status) {
                            'disetujui' => 'badge-success',
                            'menunggu' => 'badge-warning',
                            'perbaikan' => 'badge-danger',
                            default => 'badge-info'
                        };
                        $statusIcon = match($item->status) {
                            'disetujui' => '✅',
                            'menunggu' => '⏳',
                            'perbaikan' => '🔧',
                            default => '📄'
                        };
                        $statusText = match($item->status) {
                            'disetujui' => 'Disetujui',
                            'menunggu' => 'Menunggu',
                            'perbaikan' => 'Perbaikan',
                            default => ucfirst($item->status)
                        };
                    @endphp
                    <span class="badge {{ $badgeClass }}">{{ $statusIcon }} {{ $statusText }}</span>
                </td>
                <td>{{ $item->created_at ? $item->created_at->format('d/m/Y') : '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <strong>📌 Informasi Tambahan:</strong><br>
        • Total halaman laporan: {{ ceil($total / 20) }} halaman<br>
        • Data diurutkan berdasarkan tanggal upload terbaru<br>
        • Laporan ini bersifat resmi dan dapat dijadikan arsip
    </div>

    <div class="footer">
        <p>Dicetak oleh: <strong>{{ Auth::user()->name ?? 'Administrator' }}</strong> | Sistem Manajemen Perangkat Pembelajaran</p>
        <p>Dokumen ini telah ditandatangani secara elektronik | {{ date('Y') }}</p>
    </div>
</body>
</html>