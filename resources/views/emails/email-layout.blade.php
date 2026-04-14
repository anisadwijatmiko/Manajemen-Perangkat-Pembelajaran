<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Notifikasi' }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7fc;
            margin: 0;
            padding: 0;
            /* Biar body full screen */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* LANDSCAPE ROTATED */
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            
            /* INI YANG PENTING: ROTATE 90 DEGREE */
            transform: rotate(90deg);
            transform-origin: center center;
        }
        
        /* Sisanya sama kayak CSS lo sebelumnya */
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
        .email-footer {
            background: #f1f5f9;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>📋 {{ $headerTitle ?? 'Manajemen Perangkat Pembelajaran' }}</h1>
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