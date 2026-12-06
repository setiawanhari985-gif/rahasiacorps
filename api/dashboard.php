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

$auth = verifyAuthCookie();

// Proteksi halaman - redirect ke login jika belum login
if (!$auth) {
    header('Location: mlebu.php');
    exit;
}

$username   = htmlspecialchars($auth['u']);
$login_time = htmlspecialchars($auth['t']);

// Hitung jumlah PDF di folder books/
$books_dir  = __DIR__ . '/../books/';
$pdf_count  = 0;
if (is_dir($books_dir)) {
    foreach (scandir($books_dir) as $f) {
        if (strtolower(pathinfo($f, PATHINFO_EXTENSION)) === 'pdf') $pdf_count++;
    }
}

// Hitung file di folder materi/
$materi_dir   = __DIR__ . '/../materi/';
$materi_count = 0;
$materi_ext   = ['pdf','doc','docx','xls','xlsx','ppt','pptx','jpg','jpeg','png','gif','webp','bmp','svg','mp4','webm','mp3','wav','txt'];
if (is_dir($materi_dir)) {
    foreach (scandir($materi_dir) as $f) {
        if (in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), $materi_ext)) $materi_count++;
    }
}

// Hitung file di folder tugas/
$tugas_dir   = __DIR__ . '/../tugas/';
$tugas_count = 0;
if (is_dir($tugas_dir)) {
    foreach (scandir($tugas_dir) as $f) {
        if (in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), $materi_ext)) $tugas_count++;
    }
}

    // Proses logout
if (isset($_GET['logout'])) {
    setcookie(COOKIE_NAME, '', ['expires' => time() - 3600, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server HQ - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Inter:wght@300;500;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f0f4f8;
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

        .page-enter {
            animation: pageIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        @keyframes pageIn {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .card-hover {
            transition: all 0.2s ease;
        }
        .card-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(37, 99, 235, 0.12);
        }

        @keyframes pulse-ring {
            0% { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.25); }
            70% { box-shadow: 0 0 0 8px rgba(37, 99, 235, 0); }
            100% { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0); }
        }

        .avatar-pulse {
            animation: pulse-ring 2.5s ease infinite;
        }

        .status-dot {
            animation: blink 1.8s ease-in-out infinite;
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }
    </style>
</head>
<body class="min-h-screen relative overflow-x-hidden">

    <!-- Canvas Partikel Latar -->
    <canvas id="network-canvas" class="fixed inset-0 z-0 pointer-events-none"></canvas>

    <!-- Wrapper Konten -->
    <div class="relative z-10 min-h-screen flex flex-col page-enter">

        <!-- Navbar -->
        <nav class="bg-white/80 backdrop-blur-md border-b border-gray-200 shadow-sm px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <!-- Logo kecil berputar -->
                <div class="relative w-10 h-10 flex items-center justify-center">
                    <svg class="absolute inset-0 w-full h-full spin-slow text-blue-400 opacity-60" viewBox="0 0 40 40">
                        <defs>
                            <path id="navCircle" d="M 20,20 m -16,0 a 16,16 0 1,1 32,0 a 16,16 0 1,1 -32,0" />
                        </defs>
                        <text font-size="4.5" fill="currentColor" letter-spacing="1">
                            <textPath href="#navCircle">HQ · HQ · HQ · HQ · HQ ·</textPath>
                        </text>
                    </svg>
                    <div class="w-6 h-6 bg-blue-600 rounded-full flex items-center justify-center z-10">
                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L4 5v7c0 5.5 7 9.5 8 10 1-.5 8-4.5 8-10V5l-8-3z"/>
                        </svg>
                    </div>
                </div>
                <div>
                    <p class="font-black text-gray-800 tracking-wider font-cyber text-sm leading-none">SERVER HQ</p>
                    <p class="text-[10px] text-gray-400 tracking-widest">SIRRI CONTROL TOWER</p>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <!-- Navigasi -->
                <a href="perpustakaan.php" class="hidden sm:flex items-center gap-1.5 text-xs font-semibold text-gray-500 hover:text-blue-600 px-3 py-2 rounded-xl hover:bg-blue-50 transition-all">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    Perpustakaan
                </a>
                <a href="materi.php" class="hidden sm:flex items-center gap-1.5 text-xs font-semibold text-gray-500 hover:text-blue-600 px-3 py-2 rounded-xl hover:bg-blue-50 transition-all">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    Materi
                </a>
                <a href="tugas.php" class="hidden sm:flex items-center gap-1.5 text-xs font-semibold text-gray-500 hover:text-blue-600 px-3 py-2 rounded-xl hover:bg-blue-50 transition-all">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                    Tugas
                </a>

                <!-- Status online -->
                <div class="hidden sm:flex items-center gap-1.5 text-xs text-green-600 font-semibold bg-green-50 px-3 py-1.5 rounded-full border border-green-200">
                    <span class="status-dot w-2 h-2 rounded-full bg-green-500 inline-block"></span>
                    ONLINE
                </div>

                <!-- Info user + logout -->
                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-bold text-gray-700"><?= $username ?></p>
                        <p class="text-[10px] text-gray-400">Administrator</p>
                    </div>
                    <a href="?logout=1"
                       onclick="return confirm('Yakin ingin keluar?')"
                       class="flex items-center gap-1.5 text-xs font-semibold text-red-500 hover:text-white hover:bg-red-500 border border-red-200 hover:border-red-500 px-3 py-2 rounded-xl transition-all">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Logout
                    </a>
                </div>
            </div>
        </nav>

        <!-- Konten Utama -->
        <main class="flex-1 px-6 py-8 max-w-5xl mx-auto w-full">

            <!-- Selamat Datang -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-500 rounded-2xl p-6 mb-6 text-white shadow-lg flex items-center gap-5">
                <div class="avatar-pulse w-16 h-16 rounded-full bg-white/20 border-2 border-white/40 flex items-center justify-center flex-shrink-0">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-blue-100 text-sm">Selamat datang kembali,</p>
                    <h2 class="text-2xl font-black font-cyber tracking-wider"><?= strtoupper($username) ?></h2>
                    <p class="text-blue-200 text-xs mt-0.5">Login sejak: <?= $login_time ?></p>
                </div>
            </div>

            <!-- Grid Info Kartu -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                <div class="bg-white/80 backdrop-blur rounded-2xl p-5 border border-gray-100 shadow card-hover">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Status Sistem</p>
                    </div>
                    <p class="text-2xl font-black text-gray-800 font-cyber">AKTIF</p>
                    <p class="text-xs text-green-500 font-semibold mt-1">● Semua sistem berjalan normal</p>
                </div>

                <div class="bg-white/80 backdrop-blur rounded-2xl p-5 border border-gray-100 shadow card-hover">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-9 h-9 rounded-xl bg-purple-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Level Akses</p>
                    </div>
                    <p class="text-2xl font-black text-gray-800 font-cyber">LVL 2</p>
                    <p class="text-xs text-purple-500 font-semibold mt-1">● Override Administrator</p>
                </div>

                <div class="bg-white/80 backdrop-blur rounded-2xl p-5 border border-gray-100 shadow card-hover">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-9 h-9 rounded-xl bg-amber-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Sesi Login</p>
                    </div>
                    <p class="text-lg font-black text-gray-800 font-cyber" id="session-timer">00:00:00</p>
                    <p class="text-xs text-amber-500 font-semibold mt-1">● Sesi berjalan</p>
                </div>
            </div>

            <!-- Menu Navigasi Cepat -->
            <div class="mb-6">
                <h3 class="font-black text-gray-600 font-cyber tracking-wider text-xs mb-3 flex items-center gap-2 uppercase">
                    <svg class="w-3.5 h-3.5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                    </svg>
                    Menu
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                    <!-- Kartu Osiris -->
                    <a href="https://osirisai.live/?layers=maritime,satellites,cctv,cctv_previews,live_news,earthquakes,global_incidents,day_night,cables,sdk_sea,sdk_air,sdk_naval" target="_blank" class="group bg-white/80 backdrop-blur rounded-2xl p-5 border border-gray-100 shadow card-hover flex items-center gap-4 no-underline">
                        <div class="w-12 h-12 rounded-xl bg-cyan-100 group-hover:bg-cyan-600 flex items-center justify-center transition-all duration-200 flex-shrink-0">
                            <svg class="w-6 h-6 text-cyan-600 group-hover:text-white transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-black text-gray-800 text-sm font-cyber tracking-wide">OSIRIS</p>
                            <p class="text-xs text-gray-500 mt-0.5">Global intelligence map</p>
                        </div>
                        <svg class="w-4 h-4 text-gray-300 group-hover:text-cyan-500 group-hover:translate-x-1 transition-all duration-200 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                    </a>

                    <!-- Kartu Perpustakaan -->
                    <a href="perpustakaan.php" class="group bg-white/80 backdrop-blur rounded-2xl p-5 border border-gray-100 shadow card-hover flex items-center gap-4 no-underline">
                        <div class="w-12 h-12 rounded-xl bg-indigo-100 group-hover:bg-indigo-600 flex items-center justify-center transition-all duration-200 flex-shrink-0">
                            <svg class="w-6 h-6 text-indigo-600 group-hover:text-white transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-black text-gray-800 text-sm font-cyber tracking-wide">PERPUSTAKAAN</p>
                            <p class="text-xs text-gray-500 mt-0.5">
                                <?= $pdf_count ?> dokumen PDF tersedia
                            </p>
                        </div>
                        <svg class="w-4 h-4 text-gray-300 group-hover:text-indigo-500 group-hover:translate-x-1 transition-all duration-200 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>

                    <!-- Kartu Materi -->
                    <a href="materi.php" class="group bg-white/80 backdrop-blur rounded-2xl p-5 border border-gray-100 shadow card-hover flex items-center gap-4 no-underline">
                        <div class="w-12 h-12 rounded-xl bg-emerald-100 group-hover:bg-emerald-600 flex items-center justify-center transition-all duration-200 flex-shrink-0">
                            <svg class="w-6 h-6 text-emerald-600 group-hover:text-white transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-black text-gray-800 text-sm font-cyber tracking-wide">MATERI</p>
                            <p class="text-xs text-gray-500 mt-0.5">
                                <?= $materi_count ?> file tersedia
                            </p>
                        </div>
                        <svg class="w-4 h-4 text-gray-300 group-hover:text-emerald-500 group-hover:translate-x-1 transition-all duration-200 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>

                    <!-- Kartu Tugas -->
                    <a href="tugas.php" class="group bg-white/80 backdrop-blur rounded-2xl p-5 border border-gray-100 shadow card-hover flex items-center gap-4 no-underline">
                        <div class="w-12 h-12 rounded-xl bg-amber-100 group-hover:bg-amber-500 flex items-center justify-center transition-all duration-200 flex-shrink-0">
                            <svg class="w-6 h-6 text-amber-500 group-hover:text-white transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-black text-gray-800 text-sm font-cyber tracking-wide">TUGAS</p>
                            <p class="text-xs text-gray-500 mt-0.5">
                                <?= $tugas_count ?> file tersedia
                            </p>
                        </div>
                        <svg class="w-4 h-4 text-gray-300 group-hover:text-amber-500 group-hover:translate-x-1 transition-all duration-200 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>

                </div>
            </div>

            <!-- Panel Log Aktivitas -->
            <div class="bg-white/80 backdrop-blur rounded-2xl border border-gray-100 shadow p-6">
                <h3 class="font-black text-gray-700 font-cyber tracking-wider text-sm mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    LOG AKTIVITAS
                </h3>
                <div class="space-y-3 font-mono text-xs">
                    <div class="flex items-start gap-3 text-green-600">
                        <span class="text-gray-400 flex-shrink-0"><?= $login_time ?></span>
                        <span class="text-green-500 flex-shrink-0">[SUCCESS]</span>
                        <span>User <strong><?= $username ?></strong> berhasil login ke sistem.</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="text-gray-400 flex-shrink-0"><?= $login_time ?></span>
                        <span class="text-blue-500 flex-shrink-0">[INFO]</span>
                        <span>Sesi dimulai. Level akses: Administrator Override (LVL 2).</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="text-gray-400 flex-shrink-0"><?= $login_time ?></span>
                        <span class="text-blue-500 flex-shrink-0">[INFO]</span>
                        <span>Semua sistem berjalan normal. Koneksi ke Sirri Control Tower: <span class="text-green-500">STABIL</span>.</span>
                    </div>
                </div>
            </div>

        </main>

        <!-- Footer -->
        <footer class="text-center text-[11px] text-gray-400 py-4 font-mono">
            SERVER HQ · Sirri Control Tower · by Lienka Troops
        </footer>
    </div>

    <script>
        // Timer durasi sesi
        let seconds = 0;
        const timerEl = document.getElementById('session-timer');

        function pad(n) { return String(n).padStart(2, '0'); }

        setInterval(() => {
            seconds++;
            const h = Math.floor(seconds / 3600);
            const m = Math.floor((seconds % 3600) / 60);
            const s = seconds % 60;
            timerEl.textContent = `${pad(h)}:${pad(m)}:${pad(s)}`;
        }, 1000);

        // Canvas partikel
        const canvas = document.getElementById('network-canvas');
        const ctx = canvas.getContext('2d');
        let width, height, particles = [];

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
                this.vx = (Math.random() - 0.5) * 0.3;
                this.vy = (Math.random() - 0.5) * 0.3;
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
                ctx.fillStyle = 'rgba(100, 150, 255, 0.35)';
                ctx.fill();
            }
        }

        for (let i = 0; i < 50; i++) particles.push(new Particle());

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
                        ctx.strokeStyle = `rgba(100, 150, 255, ${0.1 - dist / 1200})`;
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
