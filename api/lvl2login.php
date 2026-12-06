<?php
session_start();
// Kalau sudah login, langsung ke dashboard
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server HQ - Hard Mode</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Inter:wght@300;500;700&display=swap');

        body {
            margin: 0;
            overflow: hidden;
            background-color: #f0f4f8;
            font-family: 'Inter', sans-serif;
            transition: background-color 0.1s; /* Untuk efek flashbang */
        }

        .font-cyber {
            font-family: 'Orbitron', sans-serif;
        }

        .spin-slow {
            animation: spin 20s linear infinite;
        }

        @keyframes spin {
            100% { transform: rotate(360deg); }
        }

        .shake-error {
            animation: shake 0.4s cubic-bezier(.36,.07,.19,.97) both;
        }

        @keyframes shake {
            10%, 90% { transform: translate3d(-1px, 0, 0); }
            20%, 80% { transform: translate3d(2px, 0, 0); }
            30%, 50%, 70% { transform: translate3d(-4px, 0, 0); }
            40%, 60% { transform: translate3d(4px, 0, 0); }
        }

        .modal-enter {
            opacity: 0;
            transform: scale(0.9) translateY(20px);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .modal-enter-active {
            opacity: 1;
            transform: scale(1) translateY(0);
        }

        /* Node biasa - denyut normal (samar) */
        .node-normal {
            animation: pulse-ring 3s cubic-bezier(0.215, 0.61, 0.355, 1) infinite;
        }

        @keyframes pulse-ring {
            0% { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.3); }
            70% { box-shadow: 0 0 0 6px rgba(37, 99, 235, 0); }
            100% { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0); }
        }

        /* TAMPILAN BUNGLON UNTUK TARGET */
        /* Secara default target terlihat persis seperti node normal */
        .node-target {
            background-color: #2563eb !important; 
            animation: pulse-ring 3s cubic-bezier(0.215, 0.61, 0.355, 1) infinite; 
        }

        /* Saat kelas ini ditambahkan oleh JS, target akan kilat singkat */
        .node-target-reveal {
            background-color: #38bdf8 !important; /* Biru cerah (Sky) */
            box-shadow: 0 0 15px #38bdf8, 0 0 30px #38bdf8 !important;
            transform: scale(1.3);
            transition: all 0.1s ease-in-out !important; /* Transisi sangat cepat */
        }

        /* Efek jika node salah diklik */
        .node-error {
            background-color: #ef4444 !important;
            box-shadow: 0 0 20px #ef4444 !important;
            transform: scale(1.8);
            opacity: 0;
            pointer-events: none;
            transition: all 0.3s ease-out !important;
        }
        
        /* Efek Layar Berkedip Merah (Penalti) */
        .screen-flash {
            background-color: #fca5a5 !important; /* Merah muda */
        }
    </style>
</head>
<body id="main-body" class="h-screen w-full relative">

    <!-- Latar Belakang Partikel Jaringan (Canvas) -->
    <canvas id="network-canvas" class="absolute inset-0 z-0"></canvas>

    <!-- UI Utama (Tengah) -->
    <div id="main-ui" class="absolute inset-0 z-10 flex items-center justify-center transition-opacity duration-700">
        
        <div id="center-zone" class="relative w-[500px] h-[500px] flex items-center justify-center">
            
            <svg class="absolute inset-0 w-full h-full spin-slow text-blue-500 opacity-60" viewBox="0 0 500 500">
                <defs>
                    <path id="circlePath" d="M 250, 250 m -220, 0 a 220,220 0 1,1 440,0 a 220,220 0 1,1 -440,0" />
                </defs>
                <text font-size="14" font-weight="bold" letter-spacing="4" fill="currentColor">
                    <textPath href="#circlePath" startOffset="0%">
                        + LIENKA TROOPS + SIRRI CONTROL TOWER + HQ EXECUTIVE +
                    </textPath>
                </text>
            </svg>

            <!-- Lingkaran Putih Tengah -->
            <div class="bg-white/80 backdrop-blur-md rounded-full w-[380px] h-[380px] shadow-[0_0_40px_rgba(37,99,235,0.15)] flex flex-col items-center justify-center p-8 border border-white">
                
                <div class="w-20 h-20 rounded-full border-2 border-blue-900 flex items-center justify-center mb-4 bg-blue-50">
                    <svg class="w-10 h-10 text-blue-900" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" opacity="0.2"/>
                        <path d="M12 2L4 5v7c0 5.5 7 9.5 8 10 1-.5 8-4.5 8-10V5l-8-3zm0 13a4 4 0 110-8 4 4 0 010 8z" stroke="currentColor" stroke-width="2" fill="none"/>
                        <circle cx="12" cy="11" r="2" fill="currentColor"/>
                    </svg>
                </div>

                <h1 class="text-2xl font-black text-gray-800 tracking-wider mb-1 font-cyber">SERVER HQ</h1>
                <p class="text-xs text-gray-500 tracking-widest mb-8">SIRRI CONTROL TOWER</p>

                <button id="dummy-btn" class="flex items-center gap-2 px-6 py-2.5 rounded-full border-2 border-blue-200 text-blue-600 font-semibold bg-blue-50/50 hover:bg-blue-100 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    SYSTEM LOCKED
                </button>

                <p class="text-[10px] text-gray-400 mt-10">by Lienka Troops</p>
            </div>
        </div>
    </div>

    <!-- MODAL FORM LOGIN (Tersembunyi di awal) -->
    <div id="login-modal" class="absolute inset-0 z-50 flex items-center justify-center bg-white/40 backdrop-blur-sm hidden">
        <div id="login-card" class="bg-white p-10 rounded-3xl shadow-2xl w-[90%] max-w-md border border-gray-100 modal-enter relative">
            
            <button id="close-login" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <div class="text-center mb-8">
                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path></svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 font-cyber">OVERRIDE LOGIN</h2>
                <p class="text-sm text-gray-500 mt-1">Masukkan kredensial administrator</p>
            </div>

            <form id="real-login-form" action="proses_login.php" method="POST" class="space-y-5">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">ID Pengguna</label>
                    <input type="text" name="username" required class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Kode Sandi</label>
                    <input type="password" name="password" required class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                </div>
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-xl shadow-lg transform transition-all active:scale-95 font-cyber tracking-widest mt-4">
                    AUTHORIZE
                </button>
            </form>
        </div>
    </div>

    <script>
        /* =========================================
           1. LOGIKA MINI GAME (HARD MODE)
           ========================================= */
        const mainUI = document.getElementById('main-ui');
        const mainBody = document.getElementById('main-body');
        const centerZone = document.getElementById('center-zone');
        const loginModal = document.getElementById('login-modal');
        const loginCard = document.getElementById('login-card');
        const closeLoginBtn = document.getElementById('close-login');
        const dummyBtn = document.getElementById('dummy-btn');
        
        const TOTAL_NODES = 60; // Ditingkatkan menjadi 60 untuk lebih ramai
        let activeNodes = [];
        let moveTimeouts = []; // Menyimpan timeout pergerakan individual
        let revealInterval; // Interval untuk efek kedip target

        function getRandomPosition() {
            const margin = 20;
            const maxX = window.innerWidth - margin * 2;
            const maxY = window.innerHeight - margin * 2;
            const rect = centerZone.getBoundingClientRect();
            
            let randomX, randomY;
            let isValidPosition = false;
            let attempts = 0;
            
            while (!isValidPosition && attempts < 100) {
                randomX = Math.floor(Math.random() * maxX) + margin;
                randomY = Math.floor(Math.random() * maxY) + margin;
                
                const isInsideX = randomX > rect.left - 60 && randomX < rect.right + 60;
                const isInsideY = randomY > rect.top - 60 && randomY < rect.bottom + 60;
                
                if (!(isInsideX && isInsideY)) {
                    isValidPosition = true;
                }
                attempts++;
            }
            if (!isValidPosition) return { x: margin, y: margin };
            return { x: randomX, y: randomY };
        }

        // Pergerakan dinamis individual
        function moveNode(nodeElement) {
            if(nodeElement.style.pointerEvents === 'none') return;

            const newPos = getRandomPosition();
            // Kecepatan gerak bervariasi secara liar (dari sangat cepat 0.5s hingga lambat 4s)
            const randomDuration = Math.random() < 0.2 ? (Math.random() * 500 + 500) : (Math.random() * 2500 + 1500); 
            
            nodeElement.style.transition = `transform ${randomDuration}ms cubic-bezier(0.4, 0, 0.2, 1)`;
            nodeElement.style.transform = `translate(${newPos.x}px, ${newPos.y}px)`;

            // Waktu tunggu sebelum bergerak lagi (dari 0.5s hingga 3s)
            const nextMoveDelay = Math.random() * 2500 + 500;
            const timeoutId = setTimeout(() => moveNode(nodeElement), randomDuration + nextMoveDelay);
            moveTimeouts.push(timeoutId);
        }

        function createNodes() {
            // Bersihkan state sebelumnya
            activeNodes.forEach(node => node.element.remove());
            activeNodes = [];
            moveTimeouts.forEach(clearTimeout);
            moveTimeouts = [];
            if(revealInterval) clearInterval(revealInterval);
            
            const correctIndex = Math.floor(Math.random() * TOTAL_NODES);
            let targetNodeElement = null;

            for (let i = 0; i < TOTAL_NODES; i++) {
                const node = document.createElement('div');
                const isCorrect = i === correctIndex;

                // Ukuran lebih kecil agar lebih sulit
                node.className = 'absolute w-[10px] h-[10px] rounded-full cursor-pointer z-40 border border-white/40 shadow-sm';
                
                // Semuanya terlihat seperti node jebakan pada awalnya
                node.classList.add('node-normal');
                node.style.backgroundColor = '#2563eb'; 
                
                if (isCorrect) {
                    node.classList.add('node-target');
                    targetNodeElement = node;
                }
                
                const initialPos = getRandomPosition();
                node.style.transform = `translate(${initialPos.x}px, ${initialPos.y}px)`;
                
                document.body.appendChild(node);
                
                activeNodes.push({
                    element: node,
                    isCorrect: isCorrect
                });

                node.addEventListener('click', function() {
                    if (isCorrect) {
                        handleCorrectNodeClick();
                    } else {
                        handleWrongNodeClick(this);
                    }
                });

                // Memulai pergerakan individual setelah jeda acak
                setTimeout(() => moveNode(node), Math.random() * 2000);
            }

            // Logika "Bunglon": Target hanya berkedip sebentar secara acak
            if(targetNodeElement) {
                startRevealFlash(targetNodeElement);
            }
        }

        function startRevealFlash(targetEl) {
            // Berkedip setiap 3 hingga 6 detik sekali
            const flashDelay = Math.random() * 3000 + 3000; 
            
            revealInterval = setInterval(() => {
                // Munculkan kilatan
                targetEl.classList.add('node-target-reveal');
                
                // Sembunyikan kilatan setelah sangat singkat (250ms - 400ms)
                setTimeout(() => {
                    targetEl.classList.remove('node-target-reveal');
                }, Math.random() * 150 + 250);

            }, flashDelay);
        }

        function handleWrongNodeClick(nodeElement) {
            // Efek error pada node
            nodeElement.classList.remove('node-normal');
            nodeElement.classList.add('node-error');
            
            // Penalti: Layar Flashbang (berkedip merah)
            mainBody.classList.add('screen-flash');
            setTimeout(() => {
                mainBody.classList.remove('screen-flash');
            }, 150); // Flash berlangsung 150ms

            // Hapus node dari DOM
            setTimeout(() => {
                nodeElement.remove();
            }, 300);
        }

        function handleCorrectNodeClick() {
            moveTimeouts.forEach(clearTimeout);
            if(revealInterval) clearInterval(revealInterval);
            
            activeNodes.forEach(node => {
                node.element.style.opacity = '0';
                node.element.style.pointerEvents = 'none';
            });
            
            mainUI.style.opacity = '0.1'; 
            mainUI.style.filter = 'blur(4px)';

            loginModal.classList.remove('hidden');
            setTimeout(() => {
                loginCard.classList.add('modal-enter-active');
            }, 10);
        }

        function initGame() {
            createNodes();
        }
        
        initGame();

        dummyBtn.addEventListener('click', () => {
            dummyBtn.classList.remove('shake-error');
            void dummyBtn.offsetWidth; 
            dummyBtn.classList.add('shake-error');
        });

        closeLoginBtn.addEventListener('click', () => {
            loginCard.classList.remove('modal-enter-active');
            setTimeout(() => {
                loginModal.classList.add('hidden');
                mainUI.style.opacity = '1';
                mainUI.style.filter = 'none';
                initGame();
            }, 400); 
        });

        /* =========================================
           2. LATAR BELAKANG PARTIKEL (CANVAS)
           ========================================= */
        const canvas = document.getElementById('network-canvas');
        const ctx = canvas.getContext('2d');
        let width, height;
        let particles = [];

        function resize() {
            width = canvas.width = window.innerWidth;
            height = canvas.height = window.innerHeight;
        }
        window.addEventListener('resize', resize);
        resize();

        class Particle {
            constructor() {
                this.x = Math.random() * width;
                this.y = Math.random() * height;
                this.vx = (Math.random() - 0.5) * 0.5;
                this.vy = (Math.random() - 0.5) * 0.5;
                this.radius = Math.random() * 2 + 1;
            }
            update() {
                this.x += this.vx;
                this.y += this.vy;
                if (this.x < 0 || this.x > width) this.vx = -this.vx;
                if (this.y < 0 || this.y > height) this.vy = -this.vy;
            }
            draw() {
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
                ctx.fillStyle = 'rgba(100, 150, 255, 0.5)';
                ctx.fill();
            }
        }

        for (let i = 0; i < 80; i++) particles.push(new Particle());

        function animateCanvas() {
            ctx.clearRect(0, 0, width, height);
            
            for (let i = 0; i < particles.length; i++) {
                particles[i].update();
                particles[i].draw();
                
                for (let j = i + 1; j < particles.length; j++) {
                    const dx = particles[i].x - particles[j].x;
                    const dy = particles[i].y - particles[j].y;
                    const dist = Math.sqrt(dx * dx + dy * dy);
                    
                    if (dist < 120) {
                        ctx.beginPath();
                        ctx.moveTo(particles[i].x, particles[i].y);
                        ctx.lineTo(particles[j].x, particles[j].y);
                        ctx.strokeStyle = `rgba(100, 150, 255, ${0.15 - dist/800})`;
                        ctx.stroke();
                    }
                }
            }
            requestAnimationFrame(animateCanvas);
        }
        
        window.onload = function() {
            animateCanvas();
        };
    </script>
</body>
</html>
