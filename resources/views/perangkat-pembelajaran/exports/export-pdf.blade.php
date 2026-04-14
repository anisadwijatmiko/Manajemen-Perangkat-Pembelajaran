<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Detail Perangkat Pembelajaran</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Arial', 'Helvetica', sans-serif;
            font-size: 11px;
            color: #333;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid #10b981;
        }
        .header h1 {
            font-size: 22px;
            color: #10b981;
            margin-bottom: 5px;
        }
        .header .subtitle {
            font-size: 14px;
            color: #555;
            margin: 5px 0;
        }
        
        .info-section {
            background: #f0fdf4;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 1px solid #bbf7d0;
        }
        .info-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }
        .info-item {
            flex: 1;
            min-width: 200px;
        }
        .info-label {
            font-size: 10px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .info-value {
            font-size: 14px;
            font-weight: bold;
            color: #1e293b;
            margin-top: 4px;
        }
        
        .summary-stats {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }
        .stat-card {
            flex: 1;
            background: #f8fafc;
            border-radius: 8px;
            padding: 12px;
            text-align: center;
            border: 1px solid #e2e8f0;
        }
        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #10b981;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        th {
            background: #10b981;
            color: white;
            padding: 10px;
            text-align: left;
            font-size: 10px;
        }
        td {
            border: 1px solid #e2e8f0;
            padding: 8px;
            vertical-align: top;
        }
        tr:nth-child(even) {
            background: #f8fafc;
        }
        
        .footer {
            margin-top: 25px;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 9px;
            color: #94a3b8;
        }
        
        .signature {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }
        .signature-box {
            text-align: center;
            width: 200px;
        }
        .signature-line {
            margin-top: 40px;
            border-top: 1px solid #333;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📄 DETAIL PERANGKAT PEMBELAJARAN</h1>
        <div class="subtitle">{{ $jenis->nama_jenis ?? 'Perangkat Pembelajaran' }}</div>
        <div class="subtitle" style="font-size: 12px; color: #777;">
            {{ $guruMapel->mataPelajaran->nama_mapel ?? 'Mata Pelajaran' }} | 
            Kelas {{ $guruMapel->kelas ?? '-' }} | 
            Guru: {{ $guruMapel->karyawan->nama_karyawan ?? '-' }}
        </div>
    </div>

    <div class="info-section">
        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">Mata Pelajaran</div>
                <div class="info-value">{{ $guruMapel->mataPelajaran->nama_mapel ?? '-' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Kelas</div>
                <div class="info-value">{{ $guruMapel->kelas ?? '-' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Guru Pengajar</div>
                <div class="info-value">{{ $guruMapel->karyawan->nama_karyawan ?? '-' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">NIP/NIK</div>
                <div class="info-value">{{ $guruMapel->karyawan->nip ?? '-' }}</div>
            </div>
        </div>
    </div>

    <div class="summary-stats">
        <div class="stat-card">
            <div class="stat-number">{{ $perangkat->count() }}</div>
            <div style="font-size: 10px; color: #64748b;">Total Dokumen</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $perangkat->where('status', 'disetujui')->count() }}</div>
            <div style="font-size: 10px; color: #64748b;">Disetujui</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $perangkat->where('status', 'menunggu')->count() }}</div>
            <div style="font-size: 10px; color: #64748b;">Menunggu</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $perangkat->where('status', 'perbaikan')->count() }}</div>
            <div style="font-size: 10px; color: #64748b;">Perbaikan</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Kode Arsip</th>
                <th width="20%">Nama Dokumen</th>
                <th width="10%">Tahun</th>
                <th width="10%">Semester</th>
                <th width="10%">Status</th>
                <th width="15%">Tgl Upload</th>
                <th width="15%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($perangkat as $index => $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><strong>{{ $item->kode_arsip ?? '-' }}</strong></td>
                <td>{{ $item->nama_dokumen }}</td>
                <td>{{ $item->tahun_ajaran }}</td>
                <td>{{ $item->semester }}</td>
                <td>
                    @php
                        $statusIcon = match($item->status) {
                            'disetujui' => '✅',
                            'menunggu' => '⏳',
                            'perbaikan' => '🔧',
                            default => '📄'
                        };
                    @endphp
                    {{ $statusIcon }} {{ ucfirst($item->status) }}
                 </td>
                <td>{{ $item->created_at ? $item->created_at->format('d/m/Y') : '-' }}</td>
                <td>{{ $item->keterangan ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($perangkat->where('status', 'perbaikan')->count() > 0)
    <div style="background: #fef2f2; padding: 10px; border-radius: 6px; margin-top: 15px; border-left: 3px solid #ef4444;">
        <strong>⚠️ Catatan:</strong> Terdapat {{ $perangkat->where('status', 'perbaikan')->count() }} 
        dokumen yang memerlukan perbaikan. Silakan segera direvisi.
    </div>
    @endif

    <div class="signature">
        <div class="signature-box">
            <div class="signature-line"></div>
            <div style="margin-top: 8px; font-size: 10px;">Mengetahui,<br>Kepala Sekolah</div>
        </div>
        <div class="signature-box">
            <div class="signature-line"></div>
            <div style="margin-top: 8px; font-size: 10px;">{{ $guruMapel->karyawan->nama_karyawan ?? 'Guru Pengajar' }}<br>Pembuat Dokumen</div>
        </div>
    </div>

    <div class="footer">
        <p>Dicetak oleh: <strong>{{ Auth::user()->name ?? 'Administrator' }}</strong> | Sistem Manajemen Perangkat Pembelajaran</p>
        <p>Dokumen resmi perangkat pembelajaran | {{ date('Y') }}</p>
    </div>
</body>
</html>