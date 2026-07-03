<?php
session_start();
require_once('../config/koneksi.php');

$username = trim($_POST['username']);
$password = $_POST['password'];

// Cek User
$result = queryPrepared($conn, "SELECT * FROM users WHERE username = ? AND status = 'Aktif'", "s", $username);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    
    // Verifikasi Password (Mendukung hash BCRYPT dan backward kompatibel ke MD5/Plaintext)
    if (password_verify($password, $user['password']) || md5($password) === $user['password'] || $password === $user['password']) {
        // Jika password merupakan md5 (lama), otomatis upgrade ke BCRYPT di database
        if (md5($password) === $user['password'] || $password === $user['password']) {
            $new_hash = password_hash($password, PASSWORD_DEFAULT);
            executePrepared($conn, "UPDATE users SET password = ? WHERE user_id = ?", "si", $new_hash, $user['user_id']);
        }
        
        // Set Sessions
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['avatar'] = $user['avatar'];
        $_SESSION['nim_nip'] = $user['nim_nip'] ?? '';
        $_SESSION['email'] = $user['email'] ?? '';

        // Update last login
        $now = date('Y-m-d H:i:s');
        executePrepared($conn, "UPDATE users SET last_login = ? WHERE user_id = ?", "si", $now, $user['user_id']);

        header('Location: ../pages/dashboard.php');
    } else {
        header('Location: ../login.php?error=invalid');
    }
} else {
    header('Location: ../login.php?error=notfound');
}
?>
