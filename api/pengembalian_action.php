<?php
require_once('../includes/session.php');
require_once('../config/koneksi.php');

$act = isset($_GET['act']) ? $_GET['act'] : '';

if ($act == 'return') {
    
    // ========================================
    // RBAC: Hanya Admin yang boleh konfirmasi pengembalian
    // ========================================
    if ($_SESSION['role'] !== 'Admin') {
        header("Location: ../pages/pengembalian.php?msg=forbidden");
        exit;
    }

    $id  = (int)$_GET['id'];
    $now = date('Y-m-d H:i:s');

    // 1. Ambil info peminjaman
    $query_pinjam = queryPrepared($conn, "SELECT * FROM peminjaman WHERE peminjaman_id = ?", "i", $id);
    $data_pinjam  = $query_pinjam->fetch_assoc();

    if (!$data_pinjam) {
        header("Location: ../pages/pengembalian.php?msg=not_found");
        exit;
    }

    $kunci_id = $data_pinjam['kunci_id'];

    // ========================================
    // Hitung Denda: Rp 10.000 flat jika terlambat
    // ========================================
    $batas_ts = strtotime($data_pinjam['batas_pengembalian']);
    $now_ts   = strtotime($now);
    $denda    = ($now_ts > $batas_ts) ? 10000 : 0;
    $status_denda = ($denda > 0) ? 'Belum Lunas' : 'Lunas';

    // 2. Insert ke table pengembalian
    $sql_kembali = "INSERT INTO pengembalian (peminjaman_id, kunci_id, tanggal_pengembalian, kondisi, denda, status_denda) VALUES (?, ?, ?, 'Baik', ?, ?)";
    
    if (executePrepared($conn, $sql_kembali, "iisds", $id, $kunci_id, $now, $denda, $status_denda)) {
        // 3. Update status peminjaman menjadi 'Dikembalikan'
        executePrepared($conn, "UPDATE peminjaman SET status = 'Dikembalikan' WHERE peminjaman_id = ?", "i", $id);
        
        // 4. Update status kunci menjadi 'Tersedia'
        executePrepared($conn, "UPDATE kunci SET status = 'Tersedia' WHERE kunci_id = ?", "i", $kunci_id);
        
        if ($denda > 0) {
            header("Location: ../pages/pengembalian.php?msg=returned_fine&fine=" . $denda);
        } else {
            header("Location: ../pages/pengembalian.php?msg=returned");
        }
    } else {
        header("Location: ../pages/pengembalian.php?msg=error");
    }
} elseif ($act == 'pay_fine') {
    // ========================================
    // RBAC: Hanya Admin yang boleh update manual status denda (Lunas) setelah terima cash
    // ========================================
    if ($_SESSION['role'] !== 'Admin') {
        header("Location: ../pages/laporan.php?msg=forbidden");
        exit;
    }

    $id = (int)$_GET['id'];
    
    // Update status denda ke 'Lunas'
    if (executePrepared($conn, "UPDATE pengembalian SET status_denda = 'Lunas' WHERE pengembalian_id = ?", "i", $id)) {
        header("Location: ../pages/laporan.php?report_type=denda&msg=fine_paid");
    } else {
        header("Location: ../pages/laporan.php?report_type=denda&msg=error");
    }
}
?>
