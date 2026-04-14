<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan {{ $jenis->nama_jenis }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Arial', 'Helvetica', sans-serif;
            font-size: 12px;
            color: #333;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid {{ $jenis->nama_jenis == 'Rencana Pelaksanaan Pembelajaran (RPP)' ? '#e67e22' : '#1a56db' }};
        }
        .header h1 {
            font-size: 20px;
            color: {{ $jenis->nama_jenis == 'Rencana Pelaksanaan Pembelajaran (RPP)' ? '#e67e22' : '#1a56db' }};
            margin-bottom: 5px;
        }
        .header h2 {
            font-size: 14px;
            color: #555;
            font-weight: normal;
        }
        .header p {
            font-size: 11px;
            color: #777;
            margin-top: 8px;
        }
        
        .jenis-icon {
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        .stats-grid {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }
        .stat-box {
            flex: 1;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
        }
        .stat-box.green {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }
        .stat-box.orange {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        .stat-value {
            font-size: 28px;
            font-weight: bold;
        }
        .stat-label {
            font-size: 11px;
            opacity: 0.9;
            margin-top: 5px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background: #f1f5f9;
            padding: 12px 10px;
            text-align: left;
            font-weight: 600;
            font-size: 11px;
            color: #1e293b;
            border: 1px solid #e2e8f0;
        }
        td {
            padding: 10px;
            border: 1px solid #e2e8f0;
            font-size: 11px;
        }
        tr:nth-child(even) {
            background: #f8fafc;
        }
        
        .footer {
            margin-top: 25px;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 10px;
            color: #94a3b8;
        }
        
        .rank-badge {
            display: inline-block;
            width: 24px;
            height: 24px;
            background: #e2e8f0;
            border-radius: 50%;
            text-align: center;
            line-height: 24px;
            font-weight: bold;
            font-size: 11px;
        }
        .rank-1 { background: #fbbf24; color: #78350f; }
        .rank-2 { background: #cbd5e1; color: #1e293b; }
        .rank-3 { background: #fdba74; color: #7c2d12; }
    </style>
</head>
<body>
    <div class="header">
        <div class="jenis-icon">
            @php
                $icons = [
                    'Rencana Pelaksanaan Pembelajaran' => '📖',
                    'Modul Ajar' => '📘',
                    'Silabus' => '📋',
                    'Program Tahunan' => '📅',
                    'Program Semester' => '📆',
                ];
                $matchedIcon = '📄';
                foreach($icons as $key => $icon) {
                    if(str_contains($jenis->nama_jenis, $key)) {
                        $matchedIcon = $icon;
                        break;
                    }
                }
            @endphp
            {{ $matchedIcon }}
        </div>
        <h1>LAPORAN {{ strtoupper($jenis->nama_jenis) }}</h1>
        <h2>Data Perangkat Pembelajaran per Guru & Mata Pelajaran</h2>
        <p>Tanggal Cetak: {{ date('d/m/Y H:i:s') }} | {{ date('l, d F Y') }}</p>
    </div>

    <div class="stats-grid">
        <div class="stat-box">
            <div class="stat-value">{{ $data->count() }}</div>
            <div class="stat-label">Total Guru/Mapel</div>
        </div>
        <div class="stat-box green">
            <div class="stat-value">{{ $totalFiles }}</div>
            <div class="stat-label">Total File</div>
        </div>
        <div class="stat-box orange">
            <div class="stat-value">{{ $data->avg('perangkat_count') ? number_format($data->avg('perangkat_count'), 1) : 0 }}</div>
            <div class="stat-label">Rata-rata/Mapel</div>
        </div>
    </div>

    @php
        $topGuru = $data->sortByDesc('perangkat_count')->first();
    @endphp

    @if($topGuru && $topGuru->perangkat_count > 0)
    <div style="background: #fefce8; padding: 12px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #eab308;">
        <strong>🏆 Guru dengan File Terbanyak:</strong> 
        {{ $topGuru->karyawan->nama_karyawan ?? '-' }} ({{ $topGuru->mataPelajaran->nama_mapel ?? '-' }}) 
        - {{ $topGuru->perangkat_count }} file
    </div>
    @endif

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Nama Guru</th>
                <th width="20%">Mata Pelajaran</th>
                <th width="10%">Kelas</th>
                <th width="15%">Jumlah File</th>
                <th width="30%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $item)
            <tr>
                <td>
                    @if($loop->iteration <= 3)
                        <span class="rank-badge rank-{{ $loop->iteration }}">{{ $loop->iteration }}</span>
                    @else
                        {{ $loop->iteration }}
                    @endif
                 </td>
                <td><strong>{{ $item->karyawan->nama_karyawan ?? '-' }}</strong></td>
                <td>{{ $item->mataPelajaran->nama_mapel ?? '-' }}</td>
                <td>{{ $item->kelas ?? '-' }}</td>
                <td>
                    <strong style="font-size: 16px; color: #1a56db;">{{ $item->perangkat_count ?? 0 }}</strong> file
                 </td>
                <td>
                    @php
                        $count = $item->perangkat_count ?? 0;
                        if($count == 0) $desc = 'Belum ada file';
                        elseif($count < 5) $desc = 'Perlu penambahan';
                        elseif($count < 10) $desc = 'Lengkap';
                        else $desc = 'Sangat lengkap';
                    @endphp
                    {{ $desc }}
                 </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak oleh: <strong>{{ Auth::user()->name ?? 'Administrator' }}</strong> | Sistem Manajemen Perangkat Pembelajaran</p>
        <p>* Laporan ini menampilkan ringkasan per guru-mapel untuk jenis perangkat {{ $jenis->nama_jenis }}</p>
    </div>
</body>
</html>