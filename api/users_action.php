<?php
require_once('../includes/session.php');
if ($_SESSION['role'] !== 'Admin') {
    header('Location: ../pages/dashboard.php');
    exit();
}
require_once('../config/koneksi.php');

$act = isset($_GET['act']) ? $_GET['act'] : '';

if ($act == 'add') {
    $nama     = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];
    $status   = 'Aktif';

    // Validate role
    $allowed_roles = ['Admin', 'Mahasiswa', 'Dosen', 'Staf Karyawan'];
    if (!in_array($role, $allowed_roles)) $role = 'Mahasiswa';

    $sql = "INSERT INTO users (nama, username, email, password, role, status) VALUES (?, ?, ?, ?, ?, ?)";
    if (executePrepared($conn, $sql, "ssssss", $nama, $username, $email, $password, $role, $status)) {
        header("Location: ../pages/users.php?msg=added");
    } else {
        header("Location: ../pages/users.php?msg=error");
    }
} 

elseif ($act == 'edit') {
    $id = (int)$_POST['user_id'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $status = $_POST['status'];

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $sql = "UPDATE users SET nama = ?, email = ?, role = ?, status = ?, password = ? WHERE user_id = ?";
        $isSuccess = executePrepared($conn, $sql, "sssssi", $nama, $email, $role, $status, $password, $id);
    } else {
        $sql = "UPDATE users SET nama = ?, email = ?, role = ?, status = ? WHERE user_id = ?";
        $isSuccess = executePrepared($conn, $sql, "ssssi", $nama, $email, $role, $status, $id);
    }

    if ($isSuccess) {
        header("Location: ../pages/users.php?msg=updated");
    } else {
        header("Location: ../pages/users.php?msg=error");
    }
}

elseif ($act == 'delete') {
    $id = (int)$_GET['id'];
    
    // Jangan hapus diri sendiri jika sedang login
    if ($id == $_SESSION['user_id']) {
        header("Location: ../pages/users.php?msg=self");
        exit;
    }

    $sql = "DELETE FROM users WHERE user_id = ?";
    if (executePrepared($conn, $sql, "i", $id)) {
        header("Location: ../pages/users.php?msg=deleted");
    } else {
        header("Location: ../pages/users.php?msg=error");
    }
}
?>
