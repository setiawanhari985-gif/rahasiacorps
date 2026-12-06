<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server HQ - Sirri Control Tower</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Inter:wght@300;500;700&display=swap');

        body {
            margin: 0;
            overflow: hidden;
            background-color: #f0f4f8;
            font-family: 'Inter', sans-serif;
            transition: background-color 0.1s;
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

        /* Node dekoratif */
        .node-normal {
            animation: pulse-ring 3s cubic-bezier(0.215, 0.61, 0.355, 1) infinite;
        }
        @keyframes pulse-ring {
            0%   { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.3); }
            70%  { box-shadow: 0 0 0 6px rgba(37, 99, 235, 0); }
            100% { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0); }
        }

        /* Bentuk SVG melayang */
        .shape {
            position: absolute;
            pointer-events: auto;
            cursor: pointer;
            z-index: 40;
            opacity: 0.55;
            will-change: transform;
            transition: opacity 0.3s ease, transform 0.3s ease;
        }
        .shape svg { display: block; }

        /* Animasi menghilang saat diklik */
        .shape.popping {
            opacity: 0 !important;
            transform: scale(2.5) !important;
            pointer-events: none;
            transition: opacity 0.35s ease, transform 0.35s ease !important;
        }

        /* Bola juga bisa diklik */
        .node-clickable {
            cursor: pointer;
            pointer-events: auto !important;
        }
        .node-clickable.popping {
            opacity: 0 !important;
            transform: scale(3) !important;
            transition: opacity 0.35s ease, transform 0.35s ease !important;
        }
    </style>
</head>
<body id="main-body" class="h-screen w-full relative">

    <!-- Latar Belakang Partikel Jaringan -->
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

            <!-- Lingkaran Tengah -->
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
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    SYSTEM LOCKED
                </button>

                <p class="text-[10px] text-gray-400 mt-10">Created By : Rahasia Corporation</p>
            </div>
        </div>
    </div>

    <script>
        const mainBody   = document.getElementById('main-body');
        const centerZone = document.getElementById('center-zone');
        const dummyBtn   = document.getElementById('dummy-btn');

        /* ── Posisi acak menghindari lingkaran tengah ── */
        function getRandomPosition() {
            const margin = 20;
            const maxX = window.innerWidth  - margin * 2;
            const maxY = window.innerHeight - margin * 2;
            const rect = centerZone.getBoundingClientRect();
            let rx, ry, ok = false, tries = 0;
            while (!ok && tries < 100) {
                rx = Math.floor(Math.random() * maxX) + margin;
                ry = Math.floor(Math.random() * maxY) + margin;
                const inX = rx > rect.left - 60 && rx < rect.right  + 60;
                const inY = ry > rect.top  - 60 && ry < rect.bottom + 60;
                if (!(inX && inY)) ok = true;
                tries++;
            }
            return { x: rx || margin, y: ry || margin };
        }

        /* ── Fungsi gerak universal (sama untuk semua elemen) ── */
        function startMoving(el) {
            // Simpan posisi translate saat ini agar pop bisa menggunakannya
            el._dead = false;
            el._curX = 0;
            el._curY = 0;

            function step() {
                if (el._dead) return;
                const pos = getRandomPosition();
                el._curX  = pos.x;
                el._curY  = pos.y;
                const dur  = Math.random() < 0.2
                    ? (Math.random() * 500  + 400)
                    : (Math.random() * 2500 + 1200);
                el.style.transition = `transform ${dur}ms cubic-bezier(0.4,0,0.2,1)`;
                el.style.transform  = `translate(${pos.x}px, ${pos.y}px)`;
                const wait = dur + Math.random() * 2500 + 400;
                setTimeout(step, wait);
            }
            setTimeout(step, Math.random() * 2000);
        }

        /* ── Fungsi pop (menghilang saat klik) ── */
        function popElement(el) {
            if (el._dead) return;
            el._dead = true;
            // Override transform dengan scale di posisi terakhir
            el.style.transition = 'transform 0.35s cubic-bezier(0.2,0,0,1), opacity 0.35s ease';
            el.style.transform  = `translate(${el._curX}px, ${el._curY}px) scale(2.8)`;
            el.style.opacity    = '0';
            el.style.pointerEvents = 'none';
            setTimeout(() => el.remove(), 400);
        }

        /* ══════════════════════════════════════════
           1. BOLA-BOLA BIRU
        ══════════════════════════════════════════ */
        const TOTAL_NODES = 60;

        function createNodes() {
            for (let i = 0; i < TOTAL_NODES; i++) {
                const node = document.createElement('div');
                node.style.cssText = `
                    position:absolute; width:10px; height:10px;
                    border-radius:50%; background:#2563eb;
                    border:1px solid rgba(255,255,255,0.4);
                    box-shadow:0 0 0 0 rgba(37,99,235,0.3);
                    animation:pulse-ring 3s cubic-bezier(0.215,0.61,0.355,1) infinite;
                    cursor:pointer; z-index:40;
                `;
                const pos = getRandomPosition();
                node.style.transform = `translate(${pos.x}px,${pos.y}px)`;
                node._curX = pos.x;
                node._curY = pos.y;
                document.body.appendChild(node);

                node.addEventListener('click', () => popElement(node));
                startMoving(node);
            }
        }

        /* ══════════════════════════════════════════
           2. BENTUK-BENTUK LAIN (5 tipe)
        ══════════════════════════════════════════ */
        const shapeDefs = [
            // Segitiga - merah
            {
                count: 12,
                size: () => Math.random() * 14 + 9,
                color: () => `rgba(239,68,68,${(Math.random()*0.35+0.35).toFixed(2)})`,
                svg: (s,c) => `<svg width="${s}" height="${s}" viewBox="0 0 24 24"><polygon points="12,2 22,22 2,22" fill="${c}"/></svg>`
            },
            // Kotak - hijau
            {
                count: 10,
                size: () => Math.random() * 12 + 8,
                color: () => `rgba(34,197,94,${(Math.random()*0.35+0.35).toFixed(2)})`,
                svg: (s,c) => `<svg width="${s}" height="${s}" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" fill="${c}"/></svg>`
            },
            // Berlian - kuning
            {
                count: 10,
                size: () => Math.random() * 14 + 9,
                color: () => `rgba(234,179,8,${(Math.random()*0.35+0.35).toFixed(2)})`,
                svg: (s,c) => `<svg width="${s}" height="${s}" viewBox="0 0 24 24"><rect x="6" y="6" width="12" height="12" transform="rotate(45 12 12)" fill="${c}"/></svg>`
            },
            // Silang - ungu
            {
                count: 10,
                size: () => Math.random() * 13 + 9,
                color: () => `rgba(168,85,247,${(Math.random()*0.35+0.35).toFixed(2)})`,
                svg: (s,c) => `<svg width="${s}" height="${s}" viewBox="0 0 24 24"><line x1="2" y1="2" x2="22" y2="22" stroke="${c}" stroke-width="3.5" stroke-linecap="round"/><line x1="22" y1="2" x2="2" y2="22" stroke="${c}" stroke-width="3.5" stroke-linecap="round"/></svg>`
            },
            // Bintang - oranye
            {
                count: 8,
                size: () => Math.random() * 16 + 11,
                color: () => `rgba(249,115,22,${(Math.random()*0.35+0.35).toFixed(2)})`,
                svg: (s,c) => `<svg width="${s}" height="${s}" viewBox="0 0 24 24"><polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26" fill="${c}"/></svg>`
            }
        ];

        function createShapes() {
            shapeDefs.forEach(def => {
                for (let i = 0; i < def.count; i++) {
                    const el = document.createElement('div');
                    el.style.cssText = `
                        position:absolute; z-index:40;
                        cursor:pointer; opacity:0.55;
                        pointer-events:auto;
                    `;
                    const sz    = def.size();
                    const color = def.color();
                    el.innerHTML = def.svg(sz, color);

                    const pos = getRandomPosition();
                    el.style.transform = `translate(${pos.x}px,${pos.y}px)`;
                    el._curX = pos.x;
                    el._curY = pos.y;
                    document.body.appendChild(el);

                    el.addEventListener('click', () => popElement(el));
                    startMoving(el);
                }
            });
        }

        createNodes();
        createShapes();

        dummyBtn.addEventListener('click', () => {
            dummyBtn.classList.remove('shake-error');
            void dummyBtn.offsetWidth;
            dummyBtn.classList.add('shake-error');
        });

        /* === CANVAS PARTIKEL === */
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
                        ctx.strokeStyle = `rgba(100, 150, 255, ${0.15 - dist / 800})`;
                        ctx.stroke();
                    }
                }
            }
            requestAnimationFrame(animateCanvas);
        }

        window.onload = function () {
            animateCanvas();
        };
    </script>
</body>
</html>
