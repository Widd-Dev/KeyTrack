<?php
require_once('../includes/session.php');
if ($_SESSION['role'] !== 'Admin') {
    header('Location: ../pages/dashboard.php');
    exit();
}
require_once('../config/koneksi.php');

$act = isset($_GET['act']) ? $_GET['act'] : '';

if ($act == 'add') {
    $kode = strtoupper(trim($_POST['kode_kunci']));
    $nama = trim($_POST['nama_kunci']);
    $ruangan_id = (int)$_POST['ruangan_id'];
    $status = $_POST['status'];
    $qr_code = 'KNC-' . rand(10000, 99999);

    $sql = "INSERT INTO kunci (kode_kunci, nama_kunci, ruangan_id, qr_code, status) VALUES (?, ?, ?, ?, ?)";
    
    if (executePrepared($conn, $sql, "ssiss", $kode, $nama, $ruangan_id, $qr_code, $status)) {
        header("Location: ../pages/kunci.php?msg=added");
    } else {
        header("Location: ../pages/kunci.php?msg=error");
    }
} 

elseif ($act == 'edit') {
    $id = (int)$_POST['kunci_id'];
    $kode = $_POST['kode_kunci'];
    $nama = $_POST['nama_kunci'];
    $ruangan_id = (int)$_POST['ruangan_id'];
    $status = $_POST['status'];

    $sql = "UPDATE kunci SET kode_kunci = ?, nama_kunci = ?, ruangan_id = ?, status = ? WHERE kunci_id = ?";
    if (executePrepared($conn, $sql, "ssisi", $kode, $nama, $ruangan_id, $status, $id)) {
        header("Location: ../pages/kunci.php?msg=updated");
    } else {
        header("Location: ../pages/kunci.php?msg=error");
    }
}

elseif ($act == 'delete') {
    $id = (int)$_GET['id'];
    
    // Cek apakah sedang dipinjam
    $check_res = queryPrepared($conn, "SELECT status FROM kunci WHERE kunci_id = ?", "i", $id);
    if ($check_res->fetch_assoc()['status'] == 'Dipinjam') {
        header("Location: ../pages/kunci.php?msg=borrowed");
        exit;
    }

    $sql = "DELETE FROM kunci WHERE kunci_id = ?";
    if (executePrepared($conn, $sql, "i", $id)) {
        header("Location: ../pages/kunci.php?msg=deleted");
    } else {
        header("Location: ../pages/kunci.php?msg=error");
    }
}
?>
