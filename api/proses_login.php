<?php
// ============================================================
//  KONFIGURASI AKUN
// ============================================================
$valid_users = [
    'admin'  => 'admin123',
    'sirri'  => 'sirri2024',
    'lienka' => 'lienka2024',
];

// Kunci rahasia untuk tanda tangan cookie (ganti dengan string acak milik Anda)
define('COOKIE_SECRET', 'R4h4s14C0rp5_S3cr3tK3y_2024!');
define('COOKIE_NAME', 'hq_auth');
define('COOKIE_EXPIRE', 60 * 60 * 8); // 8 jam

// Buat signed cookie: base64(payload)|hmac
function makeAuthCookie($username, $login_time) {
    $payload = base64_encode(json_encode(['u' => $username, 't' => $login_time, 'exp' => time() + COOKIE_EXPIRE]));
    $sig     = hash_hmac('sha256', $payload, COOKIE_SECRET);
    return $payload . '|' . $sig;
}

// Hanya terima method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

// Validasi tidak boleh kosong
if ($username === '' || $password === '') {
    header('Location: mlebu.php?error=empty');
    exit;
}

// Cek kredensial
if (array_key_exists($username, $valid_users) && $valid_users[$username] === $password) {
    // Login berhasil — set signed cookie
    $login_time = date('Y-m-d H:i:s');
    $cookie_val = makeAuthCookie($username, $login_time);
    setcookie(COOKIE_NAME, $cookie_val, [
        'expires'  => time() + COOKIE_EXPIRE,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    header('Location: dashboard.php');
    exit;
} else {
    // Login gagal
    header('Location: mlebu.php?error=invalid&user=' . urlencode($username));
    exit;
}
