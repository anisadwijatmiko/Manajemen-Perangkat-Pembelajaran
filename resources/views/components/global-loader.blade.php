<style>
    /* Global Loader Overlay 
       (Versi "Light Mode" netral yang sangat menyatu dengan layout bg-gray-50) 
    */
    .global-loader-overlay {
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100vh;
        /* Overlay kaca putih buram yang netral untuk layout cerah */
        background: rgba(255, 255, 255, 0.75);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        z-index: 999999;
        display: none; 
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
        flex-direction: column;
    }

    .global-loader-overlay.gl-active {
        display: flex;
        opacity: 1;
    }

    /* Dekoras background dot ala splash screen (dibuat lebih soft) */
    .gl-circle-3 {
        position: absolute; width: 150px; height: 150px;
        background: radial-gradient(circle, rgba(59,130,246,0.1) 0%, transparent 70%);
        top: 30%; left: 10%; border-radius: 50%; pointer-events: none;
        animation: glFloatCircle 12s ease-in-out infinite;
    }
    .gl-circle-4 {
        position: absolute; width: 120px; height: 120px;
        background: radial-gradient(circle, rgba(59,130,246,0.12) 0%, transparent 70%);
        bottom: 15%; right: 10%; border-radius: 50%; pointer-events: none;
        animation: glFloatCircle 7s ease-in-out infinite;
    }
    @keyframes glFloatCircle {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(30px, -30px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
    }

    /* --- Center Container --- */
    .gl-center-container {
        position: relative;
        z-index: 10;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
    }

    /* Ripples (Warna Biru Tipis bukan Putih agar terlihat di background terang) */
    .gl-ripple-layer {
        position: absolute;
        top: 50%; left: 50%;
        transform: translate(-50%, -50%);
        border-radius: 50%;
        border: 1.5px solid rgba(59, 130, 246, 0.4);
        box-sizing: border-box;
        animation: glRippleAnim 3s linear infinite;
    }
    .gl-ripple-layer:nth-child(1) { animation-delay: 0s; }
    .gl-ripple-layer:nth-child(2) { animation-delay: -1s; }
    .gl-ripple-layer:nth-child(3) { animation-delay: -2s; }
    
    @keyframes glRippleAnim {
        0% { width: 100px; height: 100px; border-width: 2px; opacity: 1; filter: drop-shadow(0 0 10px rgba(59, 130, 246, 0.3)); }
        100% { width: 350px; height: 350px; border-width: 0.5px; opacity: 0; }
    }

    /* Orbiting Particles (Sama persis dengan splash) */
    .gl-orbit-container {
        position: absolute; top: 50%; left: 50%; width: 180px; height: 180px;
        transform: translate(-50%, -50%); border-radius: 50%;
        animation: glSpinOrbit 6s linear infinite;
    }
    .gl-orbit-container-reverse {
        position: absolute; top: 50%; left: 50%; width: 250px; height: 250px;
        transform: translate(-50%, -50%); border-radius: 50%;
        animation: glSpinOrbitReverse 10s linear infinite;
    }
    .gl-orbit-dot {
        position: absolute; background: #3b82f6; border-radius: 50%;
        box-shadow: 0 0 8px #60a5fa, 0 0 12px #93c5fd;
    }
    .gl-o1-d1 { top: 0; left: 50%; transform: translateX(-50%); width: 8px; height: 8px; }
    .gl-o1-d2 { bottom: 0; left: 50%; transform: translateX(-50%); width: 6px; height: 6px; }
    .gl-o1-d3 { top: 50%; left: 0; transform: translateY(-50%); width: 5px; height: 5px; }
    .gl-o1-d4 { top: 15%; right: 15%; width: 7px; height: 7px; }
    .gl-o2-d1 { top: 20%; left: 10%; width: 4px; height: 4px; }
    .gl-o2-d2 { bottom: 15%; right: 15%; width: 5px; height: 5px; }

    @keyframes glSpinOrbit { 100% { transform: translate(-50%, -50%) rotate(360deg); } }
    @keyframes glSpinOrbitReverse { 100% { transform: translate(-50%, -50%) rotate(-360deg); } }

    /* Center Emblem (Rocking Animation dikembalikan sama dengan splash) */
    .gl-logo-wrapper {
        position: relative; z-index: 20;
        display: flex; align-items: center; justify-content: center;
        animation: glRockWrapper 5s ease-in-out infinite;
    }
    @keyframes glRockWrapper {
        0%, 100% { transform: rotate(-2deg); }
        50% { transform: rotate(2deg); }
    }

    /* Logo Card "Light Theme" agar nyambung dengan background netral terang */
    .gl-logo-card {
        font-family: 'Poppins', sans-serif;
        width: 120px; height: 120px;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 250, 252, 0.9) 100%);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border-radius: 50%;
        border: 2px solid rgba(255, 255, 255, 1);
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        /* Shadow disesuaikan jadi bayangan jatuh yang mulus bukan nean menyala */
        box-shadow: 0 10px 25px rgba(59, 130, 246, 0.2), inset 0 2px 10px rgba(255, 255, 255, 0.8);
        animation: glPulseGlow 3s ease-in-out infinite alternate;
    }
    @keyframes glPulseGlow {
        0% { box-shadow: 0 10px 25px rgba(59, 130, 246, 0.15), inset 0 -4px 15px rgba(59, 130, 246, 0.05); }
        100% { box-shadow: 0 15px 40px rgba(59, 130, 246, 0.3), inset 0 -4px 20px rgba(59, 130, 246, 0.15); }
    }

    /* Ikon diganti warnanya menjadi biru gelap agar kontras di logo terang */
    .gl-main-icon {
        font-size: 32px; 
        color: #1e40af; /* Biru Primer Dashboard Anda */
        margin-bottom: 2px;
        filter: drop-shadow(0 2px 4px rgba(30, 64, 175, 0.2));
        display: flex; align-items: center; position: relative;
    }
    .gl-main-icon i.fa-chalkboard-teacher { font-size: 32px; }
    .gl-main-icon i.fa-archive {
        position: absolute; bottom: -2px; right: -8px; font-size: 14px;
        background: #3b82f6; color: white; border-radius: 50%; padding: 4px;
        box-shadow: 0 4px 10px rgba(59, 130, 246, 0.4); 
        border: 2px solid rgba(255,255,255,1);
    }

    /* Text Bawah Netral */
    .gl-loading-wrapper {
        margin-top: 55px;
        display: flex;
        flex-direction: column;
        align-items: center;
        z-index: 20;
    }
    .gl-loading-text {
        font-family: 'Inter', sans-serif;
        color: #334155; /* Slate 700 abu-abu gelap */
        font-size: 14px;
        font-weight: 600;
        letter-spacing: 1px;
        animation: glPulseText 1.5s infinite alternate;
        text-shadow: 0 1px 2px rgba(255, 255, 255, 0.5);
    }
    @keyframes glPulseText {
        0% { opacity: 0.5; }
        100% { opacity: 1; }
    }
</style>

<div class="global-loader-overlay" id="globalPageLoader">
    <div class="gl-circle-3"></div>
    <div class="gl-circle-4"></div>

    <div class="gl-center-container">
        <!-- Ripple Animations Eksak kayak Splash -->
        <div class="gl-ripple-layer"></div>
        <div class="gl-ripple-layer"></div>
        <div class="gl-ripple-layer"></div>

        <!-- Orbiting Particles Eksak kayak Splash -->
        <div class="gl-orbit-container">
            <div class="gl-orbit-dot gl-o1-d1"></div>
            <div class="gl-orbit-dot gl-o1-d2"></div>
            <div class="gl-orbit-dot gl-o1-d3"></div>
            <div class="gl-orbit-dot gl-o1-d4"></div>
        </div>
        <div class="gl-orbit-container-reverse">
            <div class="gl-orbit-dot gl-o2-d1"></div>
            <div class="gl-orbit-dot gl-o2-d2"></div>
        </div>

        <div class="gl-logo-wrapper">
            <div class="gl-logo-card">
                <div class="gl-main-icon">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <i class="fas fa-archive"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="gl-loading-wrapper">
        <div class="gl-loading-text" id="gl-loading-text">Memproses Permintaan...</div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        window.showGlobalLoader = function(message = "Memproses Permintaan...") {
            const loader = document.getElementById('globalPageLoader');
            const textEl = document.getElementById('gl-loading-text');
            if (textEl) textEl.innerText = message;
            if (loader) {
                loader.style.display = 'flex';
                void loader.offsetWidth;
                loader.classList.add('gl-active');
            }
        };

        window.hideGlobalLoader = function() {
            const loader = document.getElementById('globalPageLoader');
            if (loader) {
                loader.style.opacity = '0';
                setTimeout(() => {
                    loader.classList.remove('gl-active');
                    loader.style.display = 'none';
                    loader.style.opacity = '1';
                }, 300);
            }
        };

        document.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function(e) {
                const target = this.getAttribute('target');
                const href = this.getAttribute('href');
                
                if (!href || href === '#' || href.startsWith('javascript:') || href.startsWith('mailto:') || target === '_blank') {
                    return;
                }
                
                if(this.hostname && this.hostname !== window.location.hostname) return;
                
                if (this.hasAttribute('download')) return;

                window.showGlobalLoader("Memuat Aplikasi...");
            });
        });

        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                if(!this.classList.contains('no-loader')) {
                    window.showGlobalLoader("Menyimpan Data...");
                }
            });
        });
        
        window.addEventListener('beforeunload', () => {
            window.showGlobalLoader("Sistem Bersiap...");
        });
        
        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                window.hideGlobalLoader();
            }
        });
    });
</script>
