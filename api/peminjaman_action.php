<?php
require_once('../includes/session.php');
require_once('../config/koneksi.php');

$act = isset($_GET['act']) ? $_GET['act'] : '';

if ($act == 'add') {
    $kunci_id = (int)$_POST['kunci_id'];
    $peminjam = $_POST['nama_peminjam'];
    $nim_nip  = $_POST['nim_nip'];
    $batas    = $_POST['batas_pengembalian'];
    $keperluan = $_POST['keperluan'];
    $petugas_id = $_SESSION['user_id'];
    $now = date('Y-m-d H:i:s');

    // Pastikan format datetime sesuai MySQL (input HTML: YYYY-MM-DDTHH:MM)
    $batas = date('Y-m-d H:i:s', strtotime($batas));

    // Cek kunci masih tersedia
    $cek_res = queryPrepared($conn, "SELECT ruangan_id, status FROM kunci WHERE kunci_id = ?", "i", $kunci_id);
    $cek = $cek_res->fetch_assoc();
    if (!$cek || $cek['status'] != 'Tersedia') {
        header("Location: ../pages/peminjaman.php?msg=error");
        exit;
    }
    $ruangan_id = $cek['ruangan_id'];

    // Insert Peminjaman
    $sql = "INSERT INTO peminjaman (kunci_id, ruangan_id, user_id, nama_peminjam, nim_nip, tanggal_pinjam, batas_pengembalian, keperluan, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Aktif')";
    
    if (executePrepared($conn, $sql, "iiisssss", $kunci_id, $ruangan_id, $petugas_id, $peminjam, $nim_nip, $now, $batas, $keperluan)) {
        executePrepared($conn, "UPDATE kunci SET status = 'Dipinjam' WHERE kunci_id = ?", "i", $kunci_id);
        // Redirect ke dashboard agar perubahan langsung terlihat
        header("Location: ../pages/dashboard.php?msg=borrowed");
    } else {
        header("Location: ../pages/peminjaman.php?msg=error");
    }
}
?>
