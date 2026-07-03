<?php
require_once('../includes/session.php');
if ($_SESSION['role'] !== 'Admin') {
    header('Location: ../pages/dashboard.php');
    exit();
}
require_once('../config/koneksi.php');

$act = isset($_GET['act']) ? $_GET['act'] : '';

if ($act == 'add') {
    $kode = $_POST['kode_ruangan'];
    $nama = $_POST['nama_ruangan'];
    $gedung = $_POST['gedung'];
    $lantai = (int)$_POST['lantai'];
    $status = $_POST['status'];

    $sql = "INSERT INTO ruangan (kode_ruangan, nama_ruangan, gedung, lantai, status) VALUES (?, ?, ?, ?, ?)";
    
    if (executePrepared($conn, $sql, "sssis", $kode, $nama, $gedung, $lantai, $status)) {
        header("Location: ../pages/ruangan.php?msg=added");
    } else {
        header("Location: ../pages/ruangan.php?msg=error");
    }
} 

elseif ($act == 'edit') {
    $id = (int)$_POST['ruangan_id'];
    $kode = $_POST['kode_ruangan'];
    $nama = $_POST['nama_ruangan'];
    $gedung = $_POST['gedung'];
    $lantai = (int)$_POST['lantai'];
    $status = $_POST['status'];

    $sql = "UPDATE ruangan SET kode_ruangan = ?, nama_ruangan = ?, gedung = ?, lantai = ?, status = ? WHERE ruangan_id = ?";
    if (executePrepared($conn, $sql, "sssisi", $kode, $nama, $gedung, $lantai, $status, $id)) {
        header("Location: ../pages/ruangan.php?msg=updated");
    } else {
        header("Location: ../pages/ruangan.php?msg=error");
    }
}

elseif ($act == 'delete') {
    $id = (int)$_GET['id'];
    
    // Cek apakah ada kunci terkait
    $check_res = queryPrepared($conn, "SELECT COUNT(*) as total FROM kunci WHERE ruangan_id = ?", "i", $id);
    if ($check_res->fetch_assoc()['total'] > 0) {
        header("Location: ../pages/ruangan.php?msg=constrained");
        exit;
    }

    $sql = "DELETE FROM ruangan WHERE ruangan_id = ?";
    if (executePrepared($conn, $sql, "i", $id)) {
        header("Location: ../pages/ruangan.php?msg=deleted");
    } else {
        header("Location: ../pages/ruangan.php?msg=error");
    }
}
?>
