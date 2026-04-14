<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Manajemen Perangkat Pembelajaran</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            /* Background gradien biru persis seperti di login.blade.php */
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* --- Dekorasi Background (Lingkaran Melayang) sama dengan login.blade.php  --- */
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

        .circle-3 {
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
        
        .circle-4 {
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

        @keyframes floatCircle {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
        }

        /* --- Main Center Container --- */
        .center-container {
            position: relative;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Ripples (Concentric Animated Rings) */
        .ripple-layer {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-sizing: border-box;
            animation: rippleAnim 3s linear infinite;
        }

        .ripple-layer:nth-child(1) { animation-delay: 0s; }
        .ripple-layer:nth-child(2) { animation-delay: -1s; }
        .ripple-layer:nth-child(3) { animation-delay: -2s; }
        
        @keyframes rippleAnim {
            0% {
                width: 140px;
                height: 140px;
                border-width: 2px;
                opacity: 1;
                filter: drop-shadow(0 0 10px rgba(96, 165, 250, 0.5));
            }
            100% {
                width: 500px;
                height: 500px;
                border-width: 0.5px;
                opacity: 0;
            }
        }

        /* Orbiting Inner Particles */
        .orbit-container {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 220px;
            height: 220px;
            transform: translate(-50%, -50%);
            border-radius: 50%;
            animation: spinOrbit 6s linear infinite;
        }

        .orbit-container-reverse {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 320px;
            height: 320px;
            transform: translate(-50%, -50%);
            border-radius: 50%;
            animation: spinOrbitReverse 10s linear infinite;
        }

        .orbit-dot {
            position: absolute;
            background: #60a5fa; /* Biru terang */
            border-radius: 50%;
            box-shadow: 0 0 8px #60a5fa, 0 0 15px #93c5fd;
        }

        /* Orbit 1 dots */
        .o1-d1 { top: 0; left: 50%; transform: translateX(-50%); width: 8px; height: 8px; }
        .o1-d2 { bottom: 0; left: 50%; transform: translateX(-50%); width: 6px; height: 6px; }
        .o1-d3 { top: 50%; left: 0; transform: translateY(-50%); width: 5px; height: 5px; }
        .o1-d4 { top: 15%; right: 15%; width: 7px; height: 7px; }
        
        /* Orbit 2 dots */
        .o2-d1 { top: 20%; left: 10%; width: 4px; height: 4px; }
        .o2-d2 { bottom: 15%; right: 15%; width: 5px; height: 5px; }

        @keyframes spinOrbit {
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }
        @keyframes spinOrbitReverse {
            100% { transform: translate(-50%, -50%) rotate(-360deg); }
        }

        /* --- Center Emblem Card --- */
        /* Kita tambahkan wrapper agar animasi ROCKING tidak terganggu oleh animasi EXIT */
        .logo-wrapper {
            position: relative;
            z-index: 20;
            display: flex;
            align-items: center;
            justify-content: center;
            /* Efek muter dikit terus menerus (Rocking) / Pendulum */
            animation: rockWrapper 5s ease-in-out infinite;
        }
        
        @keyframes rockWrapper {
            0%, 100% { transform: rotate(-2deg); }
            50% { transform: rotate(2deg); }
        }

        .logo-card {
            font-family: 'Poppins', sans-serif;
            width: 145px;
            height: 145px;
            /* Premium Glossy Glassmorphism */
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.2) 0%, rgba(255, 255, 255, 0.05) 100%);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 50%;
            border: 1.5px solid rgba(255, 255, 255, 0.5);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            box-shadow: 
                0 10px 30px rgba(30, 58, 138, 0.4), 
                inset 0 4px 20px rgba(255, 255, 255, 0.3);
            animation: pulseGlow 3s ease-in-out infinite alternate;
        }

        @keyframes pulseGlow {
            0% { box-shadow: 0 10px 30px rgba(30, 58, 138, 0.4), inset 0 4px 15px rgba(255, 255, 255, 0.2); }
            100% { box-shadow: 0 15px 50px rgba(96, 165, 250, 0.6), inset 0 4px 25px rgba(255, 255, 255, 0.5); }
        }

        .logo-card .main-icon {
            font-size: 38px;
            color: #ffffff;
            margin-bottom: 2px;
            background: linear-gradient(135deg, #ffffff, #93c5fd);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.3));
            display: flex;
            align-items: center;
            position: relative;
        }
        
        .main-icon i.fa-chalkboard-teacher {
            font-size: 38px;
        }

        /* Ikon sudut kecil yang juga ada di halaman login */
        .main-icon i.fa-archive {
            position: absolute;
            bottom: -2px;
            right: -8px;
            font-size: 16px;
            background: #2563eb;
            color: white;
            border-radius: 50%;
            padding: 5px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.4);
            -webkit-text-fill-color: white; /* mencegah ikon transparan */
            border: 2px solid rgba(255,255,255,0.8);
        }

        .brand-text {
            font-size: 15px;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.1;
            text-align: center;
            letter-spacing: -0.3px;
            margin-top: 8px;
        }

        .brand-sub {
            font-size: 9px;
            font-weight: 600;
            color: #bfdbfe; /* blue 200 */
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 2px;
        }

        /* --- Outer Titles --- */
        .loading-wrapper {
            position: absolute;
            bottom: -110px;
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 250px;
            margin-left: -125px;
            left: 50%;
        }

        .loading-text {
            color: #ffffff;    
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
            animation: floatText 2s infinite alternate;
        }
        
        @keyframes floatText {
            0% { opacity: 0.7; transform: translateY(0); }
            100% { opacity: 1; transform: translateY(-2px); }
        }

        /* Loading Progress Bar Bercahaya */
        .progress-bar-container {
            width: 100%;
            height: 5px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 10px;
            overflow: hidden;
            position: relative;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.3);
        }
        
        .progress-bar-fill {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #3b82f6, #93c5fd, #ffffff);
            background-size: 200% 100%;
            border-radius: 10px;
            
            /* Durasinya dipadatkan menjadi hanya 0.8 detik */
            animation: fillProgress 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards, shimmer 1.5s linear infinite;
            box-shadow: 0 0 15px rgba(147, 197, 253, 0.9);
        }

        @keyframes fillProgress {
            0% { width: 0%; }
            15% { width: 20%; }
            50% { width: 60%; }
            80% { width: 85%; }
            100% { width: 100%; }
        }

        @keyframes shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* --- Smooth Exit Transition --- */
        .exit-wrapper.content-exit {
            animation: zoomFadeOut 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        @keyframes zoomFadeOut {
            to {
                opacity: 0;
                transform: scale(0.8);
                filter: blur(4px);
            }
        }
    </style>
</head>
<body>

    <!-- Background decoration identical to login page -->
    <div class="circle-3"></div>
    <div class="circle-4"></div>

    <div class="center-container" id="main-content">
        
        <!-- Ripple Animations -->
        <div class="ripple-layer"></div>
        <div class="ripple-layer"></div>
        <div class="ripple-layer"></div>

        <!-- Orbiting Particles -->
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

        <!-- Kita bungkus di exit-wrapper agar saat exit tidak merusak perputaran (rocking) logo -->
        <!-- Center Emblem -->
        <div class="logo-wrapper exit-wrapper" id="exit-logo">
            <div class="logo-card">
                <!-- Icon matching login logo icon exactly -->
                <div class="main-icon">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <i class="fas fa-archive"></i>
                </div>
                
                <div class="brand-text">Manajemen</div>
                <div class="brand-sub">Pembelajaran</div>
            </div>
        </div>
        
        <!-- Loading Text Container -->
        <div class="loading-wrapper exit-wrapper" id="exit-loading">
            <div class="loading-text" id="loadingMessage">Memuat Sistem...</div>
            <div class="progress-bar-container">
                <div class="progress-bar-fill"></div>
            </div>
        </div>

    </div>

    <!-- Script for Redirect Details -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const loadingMsg = document.getElementById('loadingMessage');
            const messages = [
                "Menghubungkan Data...",
                "Memverifikasi Akses..."
            ];
            let step = 0;

            const interval = setInterval(() => {
                if(step < messages.length) {
                    loadingMsg.innerText = messages[step];
                    step++;
                }
            }, 300);

            // Redirect ultra-cepat (Durasi cuma 800ms agar sekilas terasa ngebut ala modern UI)
            setTimeout(() => {
                clearInterval(interval);
                loadingMsg.innerText = "Sistem Siap.";
                
                // Transisi Mulus (Smooth Transition)
                document.getElementById('exit-logo').classList.add('content-exit');
                document.getElementById('exit-loading').classList.add('content-exit');
                
                // Animasi keluar cuma 350ms, langsung dihantam redirect
                setTimeout(() => {
                    window.location.href = "{{ route('login') }}";
                }, 350);
            }, 800); 
        });
    </script>
</body>
</html>