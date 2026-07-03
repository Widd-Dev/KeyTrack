<?php
/**
 * ========================================
 * REGISTER ACTION - KEYTRACK UNUGHA
 * Mendukung: Mahasiswa, Dosen, Staf Karyawan
 * ========================================
 */
require_once('../config/koneksi.php');

// Pastikan kolom tambahan ada (auto-migrate jika perlu)
mysqli_query($conn, "ALTER TABLE users ADD COLUMN IF NOT EXISTS phone VARCHAR(20) AFTER role");
mysqli_query($conn, "ALTER TABLE users ADD COLUMN IF NOT EXISTS nim_nip VARCHAR(50) AFTER phone");
mysqli_query($conn, "ALTER TABLE users ADD COLUMN IF NOT EXISTS jurusan VARCHAR(100) AFTER nim_nip");
mysqli_query($conn, "ALTER TABLE users ADD COLUMN IF NOT EXISTS semester INT DEFAULT 0 AFTER jurusan");

// Ambil dan sanitasi input
$nama     = trim($_POST['nama']     ?? '');
$username = trim($_POST['username'] ?? '');
$email    = trim($_POST['email']    ?? '');
$password = $_POST['password']      ?? '';
$role     = $_POST['role']          ?? 'Mahasiswa';
$phone    = trim($_POST['phone']    ?? '');
$nim_nip  = trim($_POST['nim_nip']  ?? '');
$jurusan  = trim($_POST['jurusan']  ?? '');
$semester = (int)($_POST['semester'] ?? 0);

// Validasi role hanya yang diizinkan (bukan Admin)
$allowed_roles = ['Mahasiswa', 'Dosen', 'Staf Karyawan'];
if (!in_array($role, $allowed_roles)) {
    $role = 'Mahasiswa';
}

// Validasi field wajib
if (empty($nama) || empty($username) || empty($email) || empty($password)) {
    header("Location: ../register.php?msg=error");
    exit;
}

// Cek duplikat username atau email
$cek = queryPrepared($conn, "SELECT user_id FROM users WHERE username = ? OR email = ?", "ss", $username, $email);
if ($cek->num_rows > 0) {
    header("Location: ../register.php?msg=exists");
    exit;
}

// Hash password dengan BCRYPT
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Insert user baru
$sql = "INSERT INTO users (nama, username, email, password, role, phone, nim_nip, jurusan, semester, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Aktif')";

if (executePrepared($conn, $sql, "ssssssssi",
    $nama, $username, $email, $hashed, $role,
    $phone, $nim_nip, $jurusan, $semester
)) {
    header("Location: ../login.php?msg=registered");
} else {
    header("Location: ../register.php?msg=error");
}
?>
