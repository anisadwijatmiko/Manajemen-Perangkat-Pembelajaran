<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Manajemen Perangkat Pembelajaran - Masuk</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            padding: 20px;
        }
        
        /* Background decoration dengan animasi */
        body::before {
            content: '';
            position: fixed;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(59,130,246,0.25) 0%, transparent 70%);
            top: -80px;
            right: -80px;
            border-radius: 50%;
            pointer-events: none;
            animation: floatCircle 8s ease-in-out infinite;
        }
        
        body::after {
            content: '';
            position: fixed;
            width: 250px;
            height: 250px;
            background: radial-gradient(circle, rgba(59,130,246,0.2) 0%, transparent 70%);
            bottom: -100px;
            left: -100px;
            border-radius: 50%;
            pointer-events: none;
            animation: floatCircle 10s ease-in-out infinite reverse;
        }
        
        @keyframes floatCircle {
            0%, 100% {
                transform: translate(0, 0) scale(1);
            }
            33% {
                transform: translate(30px, -30px) scale(1.1);
            }
            66% {
                transform: translate(-20px, 20px) scale(0.9);
            }
        }
        
        body .circle-3 {
            position: fixed;
            width: 150px;
            height: 150px;
            background: radial-gradient(circle, rgba(59,130,246,0.15) 0%, transparent 70%);
            top: 30%;
            left: 10%;
            border-radius: 50%;
            pointer-events: none;
            animation: floatCircle 12s ease-in-out infinite;
        }
        
        body .circle-4 {
            position: fixed;
            width: 120px;
            height: 120px;
            background: radial-gradient(circle, rgba(59,130,246,0.18) 0%, transparent 70%);
            bottom: 15%;
            right: 10%;
            border-radius: 50%;
            pointer-events: none;
            animation: floatCircle 7s ease-in-out infinite;
        }
        
        /* CARD GOYANG/GERAK & ENTRANCE ANIMATION */
        .login-card {
            background: rgba(255, 255, 255, 0.98);
            width: 420px;
            max-width: 100%;
            padding: 32px;
            border-radius: 28px;
            box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.25);
            position: relative;
            z-index: 10;
            opacity: 0;
            animation: cardZoomIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards,
                       cardFloat 4s ease-in-out infinite 0.6s;
            transition: transform 0.3s ease;
        }
        
        .login-card:hover {
            animation-play-state: paused;
            transform: translateY(-5px);
        }
        
        @keyframes cardZoomIn {
            0% {
                opacity: 0;
                transform: scale(0.8);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes cardFloat {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-8px);
            }
        }
        
        /* Header dengan logo kiri dan teks kanan (sejajar) */
        .header-row {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 28px;
        }
        
        .logo-icon {
            position: relative;
            width: 55px;
            height: 55px;
            background: linear-gradient(135deg, #2563eb, #1e40af);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 8px 16px rgba(37, 99, 235, 0.3);
            animation: pulseLogo 2s ease-in-out infinite;
        }
        
        @keyframes pulseLogo {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 8px 16px rgba(37, 99, 235, 0.3);
            }
            50% {
                transform: scale(1.02);
                box-shadow: 0 12px 24px rgba(37, 99, 235, 0.4);
            }
        }
        
        .logo-icon i:first-child {
            font-size: 22px;
            color: white;
        }
        
        .logo-icon i:last-child {
            position: absolute;
            bottom: -6px;
            right: -6px;
            font-size: 12px;
            background: #2563eb;
            border-radius: 50%;
            padding: 3px;
            color: white;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
            animation: bounce 2s ease-in-out infinite;
        }
        
        @keyframes bounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-3px);
            }
        }
        
        .header-text {
            flex: 1;
        }
        
        .header-text h1 {
            color: #1f2937;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 4px;
        }
        
        .header-text p {
            color: #6b7280;
            font-size: 13px;
            font-weight: 400;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            color: #374151;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 6px;
        }
        
        .input-wrapper {
            position: relative;
        }
        
        .toggle-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            cursor: pointer;
            font-size: 14px;
            transition: color 0.2s, transform 0.2s;
            z-index: 5;
        }
        
        .toggle-icon:hover {
            color: #3b82f6;
            transform: translateY(-50%) scale(1.1);
        }
        
        .form-group input {
            width: 100%;
            padding: 12px 12px 12px 40px;
            border: 1.5px solid #e5e7eb;
            border-radius: 12px;
            font-size: 13px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            background: #f9fafb;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #3b82f6;
            background: white;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            transform: scale(1.01);
        }
        
        .form-group input::placeholder {
            color: #cbd5e1;
            font-size: 12px;
        }
        
        .remember-me {
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .remember-me label {
            display: inline-flex;
            align-items: center;
            color: #4b5563;
            font-size: 12px;
            cursor: pointer;
            transition: color 0.2s;
        }
        
        .remember-me label:hover {
            color: #3b82f6;
        }
        
        .remember-me input[type="checkbox"] {
            width: 14px;
            height: 14px;
            margin-right: 7px;
            border-radius: 3px;
            cursor: pointer;
            accent-color: #3b82f6;
            transition: transform 0.2s;
        }
        
        .remember-me input[type="checkbox"]:hover {
            transform: scale(1.1);
        }
        
        .forgot-link {
            color: #3b82f6;
            font-size: 12px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
        }
        
        .forgot-link:hover {
            color: #2563eb;
            text-decoration: underline;
            transform: translateX(2px);
            display: inline-block;
        }
        
        .login-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
        }
        
        .login-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .login-btn:hover::before {
            left: 100%;
        }
        
        .login-btn:hover {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px -5px rgba(37, 99, 235, 0.4);
        }
        
        .login-btn:active {
            transform: translateY(0);
        }
        
        .error-message {
            color: #ef4444;
            font-size: 11px;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 4px;
            animation: shake 0.3s ease-in-out;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        .error-message i {
            font-size: 11px;
        }
        
        .session-status {
            background: #dbeafe;
            color: #1e40af;
            padding: 10px 14px;
            border-radius: 12px;
            margin-bottom: 22px;
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            border-left: 3px solid #3b82f6;
            animation: slideIn 0.4s ease-out;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .session-status i {
            font-size: 14px;
        }
        
        .footer {
            text-align: center;
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px solid #e5e7eb;
        }
        
        .footer p {
            color: #9ca3af;
            font-size: 10px;
            transition: color 0.2s;
        }
        
        .footer p:hover {
            color: #6b7280;
        }
        
        @media (max-width: 480px) {
            .login-card {
                width: 95%;
                padding: 25px 20px;
                margin: 15px;
            }
            
            @keyframes cardFloat {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-4px); }
            }
            
            .logo-icon {
                width: 48px;
                height: 48px;
            }
            
            .logo-icon i:first-child {
                font-size: 18px;
            }
            
            .header-text h1 {
                font-size: 18px;
            }
            
            .header-text p {
                font-size: 11px;
            }
            
            .form-group input {
                padding: 10px 10px 10px 36px;
                font-size: 12px;
            }
            
            .login-btn {
                padding: 10px;
                font-size: 12px;
            }
        }
        /* --- Particle Remnants from Splash Screen --- */
        .particle-remnants {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 5;
            animation: remnantFadeOut 1.5s ease-out forwards;
            pointer-events: none;
        }

        @keyframes remnantFadeOut {
            0% { opacity: 1; transform: translate(-50%, -50%) scale(1); }
            100% { opacity: 0; transform: translate(-50%, -50%) scale(1.8); }
        }

        .particle-remnants .orbit-container {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 220px;
            height: 220px;
            transform: translate(-50%, -50%);
            border-radius: 50%;
            animation: spinOrbit 6s linear infinite;
        }

        .particle-remnants .orbit-container-reverse {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 320px;
            height: 320px;
            transform: translate(-50%, -50%);
            border-radius: 50%;
            animation: spinOrbitReverse 10s linear infinite;
        }

        .particle-remnants .orbit-dot {
            position: absolute;
            background: #60a5fa;
            border-radius: 50%;
            box-shadow: 0 0 8px #60a5fa, 0 0 15px #93c5fd;
        }

        .particle-remnants .o1-d1 { top: 0; left: 50%; transform: translateX(-50%); width: 8px; height: 8px; }
        .particle-remnants .o1-d2 { bottom: 0; left: 50%; transform: translateX(-50%); width: 6px; height: 6px; }
        .particle-remnants .o1-d3 { top: 50%; left: 0; transform: translateY(-50%); width: 5px; height: 5px; }
        .particle-remnants .o1-d4 { top: 15%; right: 15%; width: 7px; height: 7px; }
        .particle-remnants .o2-d1 { top: 20%; left: 10%; width: 4px; height: 4px; }
        .particle-remnants .o2-d2 { bottom: 15%; right: 15%; width: 5px; height: 5px; }

        @keyframes spinOrbit { 100% { transform: translate(-50%, -50%) rotate(360deg); } }
        @keyframes spinOrbitReverse { 100% { transform: translate(-50%, -50%) rotate(-360deg); } }
    </style>
</head>
<body>
    <div class="circle-3"></div>
    <div class="circle-4"></div>

    <!-- Particle Remnants dari Splash Screen -->
    <div class="particle-remnants">
        <div class="orbit-container">
            <div class="orbit-dot o1-d1"></div>
            <div class="orbit-dot o1-d2"></div>
            <div class="orbit-dot o1-d3"></div>
            <div class="orbit-dot o1-d4"></div>
        </div>
        <div class="orbit-container-reverse">
            <div class="orbit-dot o2-d1"></div>
            <div class="orbit-dot o2-d2"></div>
        </div>
    </div>

    <div class="login-card">
        <div class="header-row">
            <div class="logo-icon">
                <i class="fas fa-chalkboard-teacher"></i>
                <i class="fas fa-archive"></i>
            </div>
            <div class="header-text">
                <h1>Selamat Datang</h1>
                <p>Silakan masuk untuk melanjutkan</p>
            </div>
        </div>
        
        @if (session('status'))
            <div class="session-status">
                <i class="fas fa-info-circle"></i>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <div class="form-group">
                <label for="email">Email</label>
                <div class="input-wrapper">
                    <i class="fas fa-envelope" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: 14px;"></i>
                    <input type="email" id="email" name="email" placeholder="nama@contoh.com" value="{{ old('email') }}" required autofocus autocomplete="username" style="padding-left: 40px;">
                </div>
                @error('email')
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <div class="input-wrapper">
                    <i class="fas fa-lock toggle-icon" id="togglePassword"></i>
                    <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required autocomplete="current-password">
                </div>
                @error('password')
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>
        
            <button type="submit" class="login-btn">
                <i class="fas fa-sign-in-alt"></i>
                Masuk ke Sistem
            </button>
        </form>
        
        <div class="footer">
            <p>© {{ date('Y') }} Manajemen Perangkat Pembelajaran</p>
        </div>
    </div>
    
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');
        
        if (togglePassword && password) {
            togglePassword.addEventListener('click', function() {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                
                if (type === 'text') {
                    this.classList.remove('fa-lock');
                    this.classList.add('fa-eye');
                } else {
                    this.classList.remove('fa-eye');
                    this.classList.add('fa-lock');
                }
            });
        }
        
        const form = document.querySelector('form');
        const loginBtn = document.querySelector('.login-btn');
        
        if (form && loginBtn) {
            form.addEventListener('submit', function() {
                loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
                loginBtn.disabled = true;
            });
        }
    </script>

    <!-- Global Splash Screen Overlay -->
    @include('components.global-loader')
</body>
</html>