<?php
define('COOKIE_SECRET', 'R4h4s14C0rp5_S3cr3tK3y_2024!');
define('COOKIE_NAME', 'hq_auth');

function verifyAuthCookie() {
    if (!isset($_COOKIE[COOKIE_NAME])) return false;
    $parts = explode('|', $_COOKIE[COOKIE_NAME], 2);
    if (count($parts) !== 2) return false;
    [$payload, $sig] = $parts;
    $expected = hash_hmac('sha256', $payload, COOKIE_SECRET);
    if (!hash_equals($expected, $sig)) return false;
    $data = json_decode(base64_decode($payload), true);
    if (!$data || !isset($data['exp']) || time() > $data['exp']) return false;
    return $data;
}

// Kalau sudah login, langsung ke dashboard
if (verifyAuthCookie()) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server HQ - Override Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Inter:wght@300;500;700&display=swap');

        body {
            margin: 0;
            background-color: #f0f4f8;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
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

        .card-enter {
            animation: cardIn 0.5s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        @keyframes cardIn {
            from {
                opacity: 0;
                transform: scale(0.92) translateY(24px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .shake-error {
            animation: shake 0.4s cubic-bezier(.36,.07,.19,.97) both;
        }

        @keyframes shake {
            10%, 90% { transform: translate3d(-2px, 0, 0); }
            20%, 80% { transform: translate3d(4px, 0, 0); }
            30%, 50%, 70% { transform: translate3d(-6px, 0, 0); }
            40%, 60% { transform: translate3d(6px, 0, 0); }
        }

        .input-focus {
            transition: all 0.2s ease;
        }

        .input-focus:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        .btn-loading {
            pointer-events: none;
            opacity: 0.8;
        }

        /* Pulse untuk icon kunci */
        .lock-pulse {
            animation: lockPulse 2s ease-in-out infinite;
        }

        @keyframes lockPulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.2); }
            50% { box-shadow: 0 0 0 10px rgba(37, 99, 235, 0); }
        }
    </style>
</head>
<body class="h-screen w-full relative overflow-hidden flex items-center justify-center">

    <!-- Canvas Partikel Latar -->
    <canvas id="network-canvas" class="absolute inset-0 z-0"></canvas>

    <!-- Tombol Kembali -->
    <a href="index.php" class="absolute top-5 left-5 z-20 flex items-center gap-2 text-blue-500 hover:text-blue-700 text-sm font-semibold bg-white/70 backdrop-blur-sm px-3 py-2 rounded-xl border border-blue-100 shadow transition-all hover:shadow-md">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Kembali
    </a>

    <!-- Label versi / sistem -->
    <div class="absolute top-5 right-5 z-20 text-[10px] text-gray-400 font-mono bg-white/60 px-3 py-1 rounded-full border border-gray-200">
        SYS v2.4.1 · HQ SECURE
    </div>

    <!-- Card Login Utama -->
    <div class="relative z-10 w-[90%] max-w-md card-enter">

        <!-- Logo / Ikon Atas -->
        <div class="flex justify-center mb-6">
            <div class="relative w-[340px] h-[90px] flex items-center justify-center">
                <svg class="absolute inset-0 w-full h-full spin-slow text-blue-400 opacity-40" viewBox="0 0 340 90">
                    <defs>
                        <path id="topPath" d="M 170,45 m -150,0 a 150,40 0 1,1 300,0 a 150,40 0 1,1 -300,0" />
                    </defs>
                    <text font-size="9" font-weight="bold" letter-spacing="3" fill="currentColor">
                        <textPath href="#topPath" startOffset="0%">
                            + LIENKA TROOPS + SIRRI CONTROL TOWER + HQ EXECUTIVE +
                        </textPath>
                    </text>
                </svg>
                <div class="w-14 h-14 rounded-full bg-blue-100 lock-pulse flex items-center justify-center border-2 border-blue-200 z-10">
                    <svg class="w-7 h-7 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Card -->
        <div id="login-card" class="bg-white/90 backdrop-blur-lg rounded-3xl shadow-2xl border border-gray-100 p-8">

            <div class="text-center mb-7">
                <h1 class="text-2xl font-black text-gray-800 tracking-wider font-cyber">OVERRIDE LOGIN</h1>
                <p class="text-sm text-gray-500 mt-1">Masukkan kredensial administrator</p>
            </div>

            <?php if (isset($_GET['error'])): ?>
            <div id="error-alert" class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-600 text-sm rounded-xl px-4 py-3 mb-5 shake-error">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                </svg>
                <?php
                    $error_code = $_GET['error'];
                    if ($error_code === 'invalid') echo 'ID Pengguna atau Kode Sandi salah.';
                    elseif ($error_code === 'empty') echo 'ID Pengguna dan Kode Sandi tidak boleh kosong.';
                    else echo 'Terjadi kesalahan. Silakan coba lagi.';
                ?>
            </div>
            <?php endif; ?>

            <form action="proses_login.php" method="POST" id="login-form" class="space-y-5" novalidate>

                <!-- Input Username -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">
                        ID Pengguna
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <input
                            type="text"
                            name="username"
                            id="username"
                            placeholder="Masukkan ID pengguna"
                            value="<?php echo isset($_GET['user']) ? htmlspecialchars($_GET['user']) : ''; ?>"
                            required
                            autocomplete="username"
                            class="input-focus w-full pl-10 pr-4 py-3 bg-gray-50 rounded-xl border border-gray-200 text-gray-800 placeholder-gray-400 text-sm outline-none"
                        >
                    </div>
                </div>

                <!-- Input Password -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1.5">
                        Kode Sandi
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Masukkan kode sandi"
                            required
                            autocomplete="current-password"
                            class="input-focus w-full pl-10 pr-12 py-3 bg-gray-50 rounded-xl border border-gray-200 text-gray-800 placeholder-gray-400 text-sm outline-none"
                        >
                        <!-- Toggle show/hide password -->
                        <button type="button" id="toggle-pw" class="absolute inset-y-0 right-3.5 flex items-center text-gray-400 hover:text-gray-600 transition-colors">
                            <svg id="eye-open" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg id="eye-closed" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Tombol Submit -->
                <button
                    type="submit"
                    id="submit-btn"
                    class="w-full bg-blue-600 hover:bg-blue-700 active:scale-95 text-white font-bold py-3 px-4 rounded-xl shadow-lg transform transition-all font-cyber tracking-widest mt-2 flex items-center justify-center gap-2"
                >
                    <svg id="btn-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <span id="btn-text">AUTHORIZE</span>
                </button>

            </form>

            <p class="text-center text-[11px] text-gray-400 mt-6">by Lienka Troops · Sirri Control Tower</p>
        </div>
    </div>

    <script>
        // Toggle show/hide password
        const togglePw = document.getElementById('toggle-pw');
        const pwInput = document.getElementById('password');
        const eyeOpen = document.getElementById('eye-open');
        const eyeClosed = document.getElementById('eye-closed');

        togglePw.addEventListener('click', () => {
            const isPassword = pwInput.type === 'password';
            pwInput.type = isPassword ? 'text' : 'password';
            eyeOpen.classList.toggle('hidden', isPassword);
            eyeClosed.classList.toggle('hidden', !isPassword);
        });

        // Loading state saat submit
        const form = document.getElementById('login-form');
        const submitBtn = document.getElementById('submit-btn');
        const btnText = document.getElementById('btn-text');
        const btnIcon = document.getElementById('btn-icon');

        form.addEventListener('submit', (e) => {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();

            if (!username || !password) {
                e.preventDefault();
                const card = document.getElementById('login-card');
                card.classList.remove('shake-error');
                void card.offsetWidth;
                card.classList.add('shake-error');
                return;
            }

            submitBtn.classList.add('btn-loading');
            btnText.textContent = 'MEMPROSES...';
            btnIcon.innerHTML = '<circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>';
        });

        // Canvas partikel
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
                this.vx = (Math.random() - 0.5) * 0.4;
                this.vy = (Math.random() - 0.5) * 0.4;
                this.radius = Math.random() * 1.5 + 0.5;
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
                ctx.fillStyle = 'rgba(100, 150, 255, 0.4)';
                ctx.fill();
            }
        }

        for (let i = 0; i < 60; i++) particles.push(new Particle());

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
                        ctx.strokeStyle = `rgba(100, 150, 255, ${0.12 - dist / 1000})`;
                        ctx.stroke();
                    }
                }
            }
            requestAnimationFrame(animateCanvas);
        }

        animateCanvas();
    </script>
</body>
</html>
