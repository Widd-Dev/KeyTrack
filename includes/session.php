<?php
/**
 * ========================================
 * SESSION CHECKER
 * ========================================
 * File untuk mengecek session dan login
 */

session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . (isset($_SERVER['HTTPS']) ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'] . '/keytrack-unugha1/login.php');
    exit();
}

// Perlindungan Session Fixation & Hijacking
if (!isset($_SESSION['CREATED'])) {
    $_SESSION['CREATED'] = time();
} else if (time() - $_SESSION['CREATED'] > 1800) {
    // Regenerasi session ID setiap 30 menit
    session_regenerate_id(true);
    $_SESSION['CREATED'] = time();
}

// Generate CSRF Token untuk request method POST yang statis
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Cek CSRF token jika ini method POST dan tidak dilakukan dari fungsi tertentu
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic verification - jika tidak diset, abaikan. Tapi jika diset, harus match
    if (isset($_POST['csrf_token']) && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']) === false) {
        die("CSRF token validation failed! Please refresh and try again.");
    }
}

// Dapatkan informasi user dari session
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$role = $_SESSION['role'];
?>
