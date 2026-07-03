<?php
require_once('../includes/session.php');
require_once('../config/koneksi.php');

$user_id = $_SESSION['user_id'];

// Cek dan Tambah kolom jika belum ada (Auto-migrate)
mysqli_query($conn, "ALTER TABLE users ADD COLUMN IF NOT EXISTS nim_nip VARCHAR(50) AFTER role");
mysqli_query($conn, "ALTER TABLE users ADD COLUMN IF NOT EXISTS jurusan VARCHAR(100) AFTER nim_nip");
mysqli_query($conn, "ALTER TABLE users ADD COLUMN IF NOT EXISTS semester INT AFTER jurusan");

$nama = $_POST['nama'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$nim_nip = $_POST['nim_nip'];
$jurusan = $_POST['jurusan'];
$semester = (int)$_POST['semester'];
$new_password = $_POST['new_password'];

// Update data dasar
$sql = "UPDATE users SET nama = ?, email = ?, phone = ?, nim_nip = ?, jurusan = ?, semester = ? WHERE user_id = ?";
if (executePrepared($conn, $sql, "sssssii", $nama, $email, $phone, $nim_nip, $jurusan, $semester, $user_id)) {
    // Update password jika diisi
    if (!empty($new_password)) {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        executePrepared($conn, "UPDATE users SET password = ? WHERE user_id = ?", "si", $hashed, $user_id);
    }

    // Handle Upload Avatar
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
        $target_dir = "../assets/images/avatars/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        
        $file_ext = pathinfo($_FILES["avatar"]["name"], PATHINFO_EXTENSION);
        $file_name = "user_" . $user_id . "_" . time() . "." . $file_ext;
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["avatar"]["tmp_name"], $target_file)) {
            executePrepared($conn, "UPDATE users SET avatar = ? WHERE user_id = ?", "si", $file_name, $user_id);
            $_SESSION['avatar'] = $file_name;
        }
    }

    // Refresh session dengan data terbaru agar langsung berlaku
    $_SESSION['nama']    = $nama;
    $_SESSION['email']   = $email;
    $_SESSION['nim_nip'] = $nim_nip;

    header("Location: ../pages/profile.php?msg=saved");
} else {
    header("Location: ../pages/profile.php?msg=error");
}
?>
