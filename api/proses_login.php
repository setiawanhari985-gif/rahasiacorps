<?php
session_start();

// ============================================================
//  KONFIGURASI AKUN
//  Ganti username dan password sesuai kebutuhan Anda.
//  Untuk keamanan lebih, gunakan database dan password_hash().
// ============================================================
$valid_users = [
    'admin'  => 'admin123',
    'sirri'  => 'sirri2024',
    'lienka' => 'lienka2024',
];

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
    // Login berhasil
    session_regenerate_id(true); // Mencegah session fixation
    $_SESSION['logged_in']  = true;
    $_SESSION['username']   = $username;
    $_SESSION['login_time'] = date('Y-m-d H:i:s');

    header('Location: dashboard.php');
    exit;
} else {
    // Login gagal
    header('Location: mlebu.php?error=invalid&user=' . urlencode($username));
    exit;
}
