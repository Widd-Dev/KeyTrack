<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access']);
    exit;
}
require_once('../config/koneksi.php');
require_once('../config/helper.php');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    // CREATE - Tambah Kunci
    if ($action === 'add') {
        $kode_kunci = isset($_POST['kode_kunci']) ? strtoupper(trim($_POST['kode_kunci'])) : '';
        $nama_kunci = isset($_POST['nama_kunci']) ? trim($_POST['nama_kunci']) : '';
        $ruangan_id = isset($_POST['ruangan_id']) ? (int)$_POST['ruangan_id'] : 0;
        $status = isset($_POST['status']) ? $_POST['status'] : 'Tersedia';
        
        // Validasi
        if (empty($kode_kunci) || empty($nama_kunci) || !$ruangan_id) {
            echo json_encode(['status' => 'error', 'message' => 'Semua field harus diisi']);
            exit;
        }
        
        // Cek kode kunci sudah ada
        $check = query("SELECT kunci_id FROM kunci WHERE kode_kunci = '$kode_kunci'", $conn);
        if ($check->num_rows > 0) {
            echo json_encode(['status' => 'error', 'message' => 'Kode kunci sudah ada']);
            exit;
        }
        
        // Generate QR code
        $qr_code = 'KNC-' . rand(10000, 99999);
        
        $sql = "INSERT INTO kunci (kode_kunci, nama_kunci, ruangan_id, qr_code, status, created_at) 
                VALUES ('$kode_kunci', '$nama_kunci', $ruangan_id, '$qr_code', '$status', NOW())";
        
        if (execute($sql, $conn)) {
            echo json_encode(['status' => 'success', 'message' => 'Kunci berhasil ditambahkan']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menambahkan kunci']);
        }
    }
    
    // UPDATE - Edit Kunci
    elseif ($action === 'edit') {
        $kunci_id = isset($_POST['kunci_id']) ? (int)$_POST['kunci_id'] : 0;
        $nama_kunci = isset($_POST['nama_kunci']) ? trim($_POST['nama_kunci']) : '';
        $ruangan_id = isset($_POST['ruangan_id']) ? (int)$_POST['ruangan_id'] : 0;
        $status = isset($_POST['status']) ? $_POST['status'] : 'Tersedia';
        
        if (!$kunci_id || empty($nama_kunci)) {
            echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
            exit;
        }
        
        $sql = "UPDATE kunci SET nama_kunci='$nama_kunci', ruangan_id=$ruangan_id, status='$status', updated_at=NOW() 
                WHERE kunci_id=$kunci_id";
        
        if (execute($sql, $conn)) {
            echo json_encode(['status' => 'success', 'message' => 'Kunci berhasil diperbarui']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui kunci']);
        }
    }
    
    // DELETE - Hapus Kunci
    elseif ($action === 'delete') {
        $kunci_id = isset($_POST['kunci_id']) ? (int)$_POST['kunci_id'] : 0;
        
        if (!$kunci_id) {
            echo json_encode(['status' => 'error', 'message' => 'Kunci ID tidak valid']);
            exit;
        }
        
        $sql = "DELETE FROM kunci WHERE kunci_id=$kunci_id";
        
        if (execute($sql, $conn)) {
            echo json_encode(['status' => 'success', 'message' => 'Kunci berhasil dihapus']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus kunci']);
        }
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
?>
