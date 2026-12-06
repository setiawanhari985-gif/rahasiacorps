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

if (!$auth) {
    header('Location: mlebu.php');
    exit;
}

$username = htmlspecialchars($auth['u']);

// Ekstensi yang didukung
$allowed_ext = [
    'pdf'  => 'pdf',
    'doc'  => 'word', 'docx' => 'word',
    'xls'  => 'excel', 'xlsx' => 'excel',
    'ppt'  => 'ppt', 'pptx' => 'ppt',
    'jpg'  => 'image', 'jpeg' => 'image', 'png' => 'image',
    'gif'  => 'image', 'webp' => 'image', 'bmp' => 'image',
    'svg'  => 'image',
    'mp4'  => 'video', 'webm' => 'video', 'ogg' => 'video',
    'mp3'  => 'audio', 'wav'  => 'audio',
    'txt'  => 'text',
];

$materi_dir = __DIR__ . '/../materi/';
$files = [];

if (is_dir($materi_dir)) {
    $scan = scandir($materi_dir);
    foreach ($scan as $file) {
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (isset($allowed_ext[$ext])) {
            $filepath = $materi_dir . $file;
            $files[] = [
                'name'     => $file,
                'title'    => pathinfo($file, PATHINFO_FILENAME),
                'ext'      => $ext,
                'type'     => $allowed_ext[$ext],
                'size'     => filesize($filepath),
                'modified' => filemtime($filepath),
                'url'      => 'materi/' . rawurlencode($file),
            ];
        }
    }
    usort($files, function($a, $b) { return strcasecmp($a['title'], $b['title']); });
}

function formatSize($bytes) {
    if ($bytes >= 1048576) return round($bytes / 1048576, 1) . ' MB';
    if ($bytes >= 1024)    return round($bytes / 1024, 1) . ' KB';
    return $bytes . ' B';
}

// Ikon & warna berdasarkan tipe
function typeIcon($type, $ext) {
    switch ($type) {
        case 'pdf':   return ['icon' => 'M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z', 'bg' => 'bg-red-50 border-red-100', 'color' => 'text-red-500', 'label' => 'PDF'];
        case 'word':  return ['icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'bg' => 'bg-blue-50 border-blue-100', 'color' => 'text-blue-600', 'label' => strtoupper($ext)];
        case 'excel': return ['icon' => 'M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2', 'bg' => 'bg-green-50 border-green-100', 'color' => 'text-green-600', 'label' => strtoupper($ext)];
        case 'ppt':   return ['icon' => 'M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z', 'bg' => 'bg-orange-50 border-orange-100', 'color' => 'text-orange-500', 'label' => strtoupper($ext)];
        case 'image': return ['icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z', 'bg' => 'bg-pink-50 border-pink-100', 'color' => 'text-pink-500', 'label' => strtoupper($ext)];
        case 'video': return ['icon' => 'M15 10l4.553-2.069A1 1 0 0121 8.871v6.258a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z', 'bg' => 'bg-purple-50 border-purple-100', 'color' => 'text-purple-500', 'label' => strtoupper($ext)];
        case 'audio': return ['icon' => 'M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3', 'bg' => 'bg-indigo-50 border-indigo-100', 'color' => 'text-indigo-500', 'label' => strtoupper($ext)];
        default:      return ['icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'bg' => 'bg-gray-50 border-gray-100', 'color' => 'text-gray-500', 'label' => strtoupper($ext)];
    }
}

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
    <title>Materi - Server HQ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Inter:wght@300;500;700&display=swap');
        body { font-family: 'Inter', sans-serif; background-color: #f0f4f8; }
        .font-cyber { font-family: 'Orbitron', sans-serif; }
        .spin-slow { animation: spin 20s linear infinite; }
        @keyframes spin { 100% { transform: rotate(360deg); } }
        .page-enter { animation: pageIn 0.5s cubic-bezier(0.4,0,0.2,1) forwards; }
        @keyframes pageIn {
            from { opacity:0; transform:translateY(16px); }
            to   { opacity:1; transform:translateY(0); }
        }
        .file-card { transition: all 0.2s ease; }
        .file-card:hover { transform: translateY(-4px); box-shadow: 0 16px 35px rgba(37,99,235,0.13); }
        .file-card:hover .file-icon { background-color: #2563eb; border-color: #2563eb; }
        .file-card:hover .file-icon svg { color: white; }
        .search-input:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.15); }
        .status-dot { animation: blink 1.8s ease-in-out infinite; }
        @keyframes blink { 0%,100%{opacity:1}50%{opacity:0.3} }
        .empty-bounce { animation: emptyFloat 3s ease-in-out infinite; }
        @keyframes emptyFloat { 0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)} }

        /* Modal viewer */
        #viewer-modal { display:none; }
        #viewer-modal.open { display:flex; }
        .viewer-frame { width:100%; height:80vh; border:none; border-radius:0.75rem; }
    </style>
</head>
<body class="min-h-screen relative overflow-x-hidden">

    <canvas id="network-canvas" class="fixed inset-0 z-0 pointer-events-none"></canvas>

    <div class="relative z-10 min-h-screen flex flex-col page-enter">

        <!-- Navbar -->
        <nav class="bg-white/80 backdrop-blur-md border-b border-gray-200 shadow-sm px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="relative w-10 h-10 flex items-center justify-center">
                    <svg class="absolute inset-0 w-full h-full spin-slow text-blue-400 opacity-60" viewBox="0 0 40 40">
                        <defs><path id="navCircle" d="M 20,20 m -16,0 a 16,16 0 1,1 32,0 a 16,16 0 1,1 -32,0"/></defs>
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

            <div class="flex items-center gap-2">
                <a href="dashboard.php" class="hidden sm:flex items-center gap-1.5 text-xs font-semibold text-gray-500 hover:text-blue-600 px-3 py-2 rounded-xl hover:bg-blue-50 transition-all">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Dashboard
                </a>
                <a href="perpustakaan.php" class="hidden sm:flex items-center gap-1.5 text-xs font-semibold text-gray-500 hover:text-blue-600 px-3 py-2 rounded-xl hover:bg-blue-50 transition-all">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    Perpustakaan
                </a>
                <a href="materi.php" class="hidden sm:flex items-center gap-1.5 text-xs font-semibold text-blue-600 bg-blue-50 px-3 py-2 rounded-xl border border-blue-200 transition-all">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    Materi
                </a>
                <a href="tugas.php" class="hidden sm:flex items-center gap-1.5 text-xs font-semibold text-gray-500 hover:text-blue-600 px-3 py-2 rounded-xl hover:bg-blue-50 transition-all">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    Tugas
                </a>

                <div class="hidden sm:flex items-center gap-1.5 text-xs text-green-600 font-semibold bg-green-50 px-3 py-1.5 rounded-full border border-green-200 ml-1">
                    <span class="status-dot w-2 h-2 rounded-full bg-green-500 inline-block"></span>
                    ONLINE
                </div>

                <div class="flex items-center gap-3 ml-1">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-bold text-gray-700"><?= $username ?></p>
                        <p class="text-[10px] text-gray-400">Administrator</p>
                    </div>
                    <a href="?logout=1" onclick="return confirm('Yakin ingin keluar?')"
                       class="flex items-center gap-1.5 text-xs font-semibold text-red-500 hover:text-white hover:bg-red-500 border border-red-200 hover:border-red-500 px-3 py-2 rounded-xl transition-all">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Logout
                    </a>
                </div>
            </div>
        </nav>

        <!-- Konten -->
        <main class="flex-1 px-6 py-8 max-w-5xl mx-auto w-full">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-xl font-black text-gray-800 font-cyber tracking-wider flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                        MATERI
                    </h2>
                    <p class="text-sm text-gray-500 mt-0.5"><?= count($files) ?> file tersedia</p>
                </div>
                <div class="relative w-full sm:w-64">
                    <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <input type="text" id="search-input" placeholder="Cari file..."
                           class="search-input w-full pl-9 pr-4 py-2.5 bg-white/80 backdrop-blur rounded-xl border border-gray-200 text-sm text-gray-700 placeholder-gray-400 outline-none transition-all">
                </div>
            </div>

            <?php if (empty($files)): ?>
            <div class="flex flex-col items-center justify-center py-24 text-center">
                <div class="empty-bounce mb-6">
                    <div class="w-20 h-20 rounded-2xl bg-blue-50 border-2 border-dashed border-blue-200 flex items-center justify-center">
                        <svg class="w-10 h-10 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                </div>
                <h3 class="text-lg font-bold text-gray-600 font-cyber">BELUM ADA MATERI</h3>
                <p class="text-sm text-gray-400 mt-2 max-w-xs">
                    Letakkan file ke dalam folder <code class="bg-gray-100 px-1.5 py-0.5 rounded text-blue-600">materi/</code> dan akan muncul di sini secara otomatis.
                </p>
                <p class="text-xs text-gray-400 mt-2">Format didukung: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, JPG, PNG, GIF, WEBP, MP4, MP3, TXT</p>
            </div>
            <?php else: ?>
            <div id="files-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($files as $f):
                    $ti = typeIcon($f['type'], $f['ext']);
                ?>
                <div class="file-card bg-white/85 backdrop-blur rounded-2xl border border-gray-100 shadow p-5 flex flex-col gap-3"
                     data-title="<?= strtolower(htmlspecialchars($f['title'])) ?>">
                    <div class="flex items-start gap-4">
                        <div class="file-icon flex-shrink-0 w-12 h-12 rounded-xl <?= $ti['bg'] ?> border flex items-center justify-center transition-all duration-200">
                            <svg class="w-6 h-6 <?= $ti['color'] ?> transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $ti['icon'] ?>"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-bold text-gray-800 text-sm leading-snug line-clamp-2"><?= htmlspecialchars($f['title']) ?></p>
                            <div class="flex items-center gap-2 mt-1.5 flex-wrap">
                                <span class="text-[11px] text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full font-mono"><?= $ti['label'] ?></span>
                                <span class="text-[11px] text-gray-400"><?= formatSize($f['size']) ?></span>
                                <span class="text-[11px] text-gray-400"><?= date('d M Y', $f['modified']) ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-2 mt-auto pt-1">
                        <?php
                        $viewable = in_array($f['type'], ['pdf','image','video','audio','text']);
                        $officeViewable = in_array($f['type'], ['word','excel','ppt']);
                        $viewUrl = htmlspecialchars($f['url']);
                        ?>
                        <?php if ($viewable): ?>
                        <button onclick="openViewer('<?= $viewUrl ?>','<?= $f['type'] ?>','<?= htmlspecialchars(addslashes($f['title'])) ?>')"
                                class="flex-1 flex items-center justify-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2.5 px-3 rounded-xl transition-all active:scale-95">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            Buka
                        </button>
                        <?php elseif ($officeViewable): ?>
                        <a href="https://docs.google.com/viewer?url=<?= urlencode('http://'.$_SERVER['HTTP_HOST'].'/server/'.$f['url']) ?>&embedded=true" target="_blank"
                           class="flex-1 flex items-center justify-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2.5 px-3 rounded-xl transition-all active:scale-95">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            Buka
                        </a>
                        <?php else: ?>
                        <a href="<?= $viewUrl ?>" target="_blank"
                           class="flex-1 flex items-center justify-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2.5 px-3 rounded-xl transition-all active:scale-95">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            Buka
                        </a>
                        <?php endif; ?>
                        <a href="<?= $viewUrl ?>" download="<?= htmlspecialchars($f['name']) ?>"
                           class="flex items-center justify-center gap-1.5 border border-gray-200 hover:border-blue-300 text-gray-500 hover:text-blue-600 text-xs font-bold py-2.5 px-3 rounded-xl transition-all active:scale-95 bg-white/80">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Unduh
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div id="no-result" class="hidden text-center py-16">
                <p class="text-gray-400 text-sm">Tidak ada file yang cocok dengan pencarian.</p>
            </div>
            <?php endif; ?>
        </main>

        <footer class="text-center text-[11px] text-gray-400 py-4 font-mono">
            SERVER HQ · Sirri Control Tower · by Lienka Troops
        </footer>
    </div>

    <!-- Modal Viewer -->
    <div id="viewer-modal" class="fixed inset-0 z-50 items-center justify-center bg-black/70 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl flex flex-col max-h-[95vh]">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <p id="viewer-title" class="font-bold text-gray-800 text-sm truncate pr-4"></p>
                <button onclick="closeViewer()" class="flex-shrink-0 w-8 h-8 rounded-xl bg-gray-100 hover:bg-red-100 hover:text-red-500 flex items-center justify-center transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div id="viewer-body" class="flex-1 overflow-auto p-4"></div>
        </div>
    </div>

    <script>
        // Search
        const searchInput = document.getElementById('search-input');
        const filesGrid   = document.getElementById('files-grid');
        const noResult    = document.getElementById('no-result');
        if (searchInput && filesGrid) {
            searchInput.addEventListener('input', () => {
                const q = searchInput.value.toLowerCase().trim();
                const cards = filesGrid.querySelectorAll('.file-card');
                let visible = 0;
                cards.forEach(c => {
                    const match = (c.dataset.title || '').includes(q);
                    c.style.display = match ? '' : 'none';
                    if (match) visible++;
                });
                if (noResult) noResult.classList.toggle('hidden', visible > 0);
            });
        }

        // Viewer
        function openViewer(url, type, title) {
            const modal = document.getElementById('viewer-modal');
            const body  = document.getElementById('viewer-body');
            document.getElementById('viewer-title').textContent = title;

            let html = '';
            if (type === 'pdf') {
                html = `<iframe src="${url}" class="viewer-frame" style="width:100%;height:75vh;border:none;border-radius:0.75rem;"></iframe>`;
            } else if (type === 'image') {
                html = `<div class="flex items-center justify-center"><img src="${url}" alt="${title}" style="max-width:100%;max-height:75vh;border-radius:0.75rem;object-fit:contain;"></div>`;
            } else if (type === 'video') {
                html = `<video controls style="width:100%;max-height:75vh;border-radius:0.75rem;"><source src="${url}">Browser tidak mendukung video.</video>`;
            } else if (type === 'audio') {
                html = `<div class="flex items-center justify-center py-10"><audio controls style="width:100%;"><source src="${url}">Browser tidak mendukung audio.</audio></div>`;
            } else if (type === 'text') {
                html = `<iframe src="${url}" class="viewer-frame" style="width:100%;height:75vh;border:none;border-radius:0.75rem;background:#f9fafb;"></iframe>`;
            }
            body.innerHTML = html;
            modal.classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closeViewer() {
            const modal = document.getElementById('viewer-modal');
            modal.classList.remove('open');
            document.getElementById('viewer-body').innerHTML = '';
            document.body.style.overflow = '';
        }

        document.getElementById('viewer-modal').addEventListener('click', function(e) {
            if (e.target === this) closeViewer();
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeViewer();
        });

        // Canvas partikel
        const canvas = document.getElementById('network-canvas');
        const ctx = canvas.getContext('2d');
        let width, height, particles = [];
        function resize() { width = canvas.width = window.innerWidth; height = canvas.height = window.innerHeight; }
        window.addEventListener('resize', resize); resize();
        class Particle {
            constructor() { this.x=Math.random()*width; this.y=Math.random()*height; this.vx=(Math.random()-.5)*.4; this.vy=(Math.random()-.5)*.4; this.radius=Math.random()*1.5+.5; }
            update() { this.x+=this.vx; this.y+=this.vy; if(this.x<0||this.x>width)this.vx=-this.vx; if(this.y<0||this.y>height)this.vy=-this.vy; }
            draw() { ctx.beginPath(); ctx.arc(this.x,this.y,this.radius,0,Math.PI*2); ctx.fillStyle='rgba(100,150,255,0.35)'; ctx.fill(); }
        }
        for(let i=0;i<50;i++) particles.push(new Particle());
        function animateCanvas() {
            ctx.clearRect(0,0,width,height);
            for(let i=0;i<particles.length;i++){
                particles[i].update(); particles[i].draw();
                for(let j=i+1;j<particles.length;j++){
                    const dx=particles[i].x-particles[j].x, dy=particles[i].y-particles[j].y;
                    const dist=Math.sqrt(dx*dx+dy*dy);
                    if(dist<120){ ctx.beginPath(); ctx.moveTo(particles[i].x,particles[i].y); ctx.lineTo(particles[j].x,particles[j].y); ctx.strokeStyle=`rgba(100,150,255,${.1-dist/1200})`; ctx.stroke(); }
                }
            }
            requestAnimationFrame(animateCanvas);
        }
        animateCanvas();
    </script>
</body>
</html>
