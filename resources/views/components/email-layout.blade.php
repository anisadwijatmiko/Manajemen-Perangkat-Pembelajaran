@props(['title' => 'Notifikasi', 'headerTitle' => 'Manajemen Perangkat Pembelajaran', 'headerSubtitle' => null])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7fc;
            margin: 0;
            padding: 20px;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .email-header {
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            padding: 30px 20px;
            text-align: center;
        }
        .email-header h1 {
            color: white;
            margin: 0;
            font-size: 24px;
        }
        .email-header p {
            color: rgba(255,255,255,0.8);
            margin: 8px 0 0;
            font-size: 14px;
        }
        .email-body {
            padding: 30px;
        }
        .status-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .status-perbaikan { background: #ffedd5; color: #9a3412; }
        .status-disetujui { background: #dcfce7; color: #166534; }
        .status-menunggu { background: #fef08a; color: #854d0e; }
        .info-box {
            background: #f8fafc;
            border-left: 4px solid #3b82f6;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .info-box-warning {
            border-left-color: #f59e0b;
        }
        .catatan-box {
            background: #fffbeb;
            border: 1px solid #fde68a;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .catatan-box p {
            margin: 0;
            color: #92400e;
            font-style: italic;
        }
        .btn-link {
            display: inline-block;
            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: white;
            text-decoration: none;
            padding: 12px 28px;
            border-radius: 8px;
            margin: 20px 0;
            font-weight: bold;
        }
        .email-footer {
            background: #f1f5f9;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #64748b;
        }
        hr {
            border: none;
            border-top: 1px solid #e2e8f0;
            margin: 20px 0;
        }
        .text-center { text-align: center; }
        .text-muted { color: #94a3b8; font-size: 12px; }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>📋 {{ $headerTitle }}</h1>
            @if($headerSubtitle)
                <p>{{ $headerSubtitle }}</p>
            @endif
        </div>

        <div class="email-body">
            {{ $slot }}
        </div>

        <div class="email-footer">
            <p>&copy; {{ date('Y') }} Manajemen Perangkat Pembelajaran</p>
        </div>
    </div>
</body>
</html>