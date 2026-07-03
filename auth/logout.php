<?php
/**
 * ========================================
 * LOGOUT - KELUAR DARI APLIKASI
 * ========================================
 * File untuk logout user
 */

session_start();

// Hapus semua session
session_destroy();

// Hapus cookie jika ada
if (isset($_COOKIE['username'])) {
    setcookie('username', '', time() - 3600, '/');
}

// Redirect ke login
header('Location: ../login.php?logout=success');
exit();
?>
