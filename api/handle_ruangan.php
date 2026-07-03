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
    
    // CREATE - Tambah Ruangan
    if ($action === 'add') {
        $kode_ruangan = isset($_POST['kode_ruangan']) ? strtoupper(trim($_POST['kode_ruangan'])) : '';
        $nama_ruangan = isset($_POST['nama_ruangan']) ? trim($_POST['nama_ruangan']) : '';
        $gedung = isset($_POST['gedung']) ? trim($_POST['gedung']) : '';
        $lantai = isset($_POST['lantai']) ? (int)$_POST['lantai'] : 1;
        $status = isset($_POST['status']) ? $_POST['status'] : 'Aktif';
        
        // Validasi
        if (empty($kode_ruangan) || empty($nama_ruangan)) {
            echo json_encode(['status' => 'error', 'message' => 'Kode dan nama ruangan harus diisi']);
            exit;
        }
        
        // Cek kode ruangan sudah ada
        $check = query("SELECT ruangan_id FROM ruangan WHERE kode_ruangan = '$kode_ruangan'", $conn);
        if ($check->num_rows > 0) {
            echo json_encode(['status' => 'error', 'message' => 'Kode ruangan sudah ada']);
            exit;
        }
        
        $sql = "INSERT INTO ruangan (kode_ruangan, nama_ruangan, gedung, lantai, status, created_at) 
                VALUES ('$kode_ruangan', '$nama_ruangan', '$gedung', $lantai, '$status', NOW())";
        
        if (execute($sql, $conn)) {
            echo json_encode(['status' => 'success', 'message' => 'Ruangan berhasil ditambahkan']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menambahkan ruangan']);
        }
    }
    
    // UPDATE - Edit Ruangan
    elseif ($action === 'edit') {
        $ruangan_id = isset($_POST['ruangan_id']) ? (int)$_POST['ruangan_id'] : 0;
        $nama_ruangan = isset($_POST['nama_ruangan']) ? trim($_POST['nama_ruangan']) : '';
        $gedung = isset($_POST['gedung']) ? trim($_POST['gedung']) : '';
        $lantai = isset($_POST['lantai']) ? (int)$_POST['lantai'] : 1;
        $status = isset($_POST['status']) ? $_POST['status'] : 'Aktif';
        
        if (!$ruangan_id || empty($nama_ruangan)) {
            echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
            exit;
        }
        
        $sql = "UPDATE ruangan SET nama_ruangan='$nama_ruangan', gedung='$gedung', lantai=$lantai, status='$status', updated_at=NOW() 
                WHERE ruangan_id=$ruangan_id";
        
        if (execute($sql, $conn)) {
            echo json_encode(['status' => 'success', 'message' => 'Ruangan berhasil diperbarui']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui ruangan']);
        }
    }
    
    // DELETE - Hapus Ruangan
    elseif ($action === 'delete') {
        $ruangan_id = isset($_POST['ruangan_id']) ? (int)$_POST['ruangan_id'] : 0;
        
        if (!$ruangan_id) {
            echo json_encode(['status' => 'error', 'message' => 'Ruangan ID tidak valid']);
            exit;
        }
        
        $sql = "DELETE FROM ruangan WHERE ruangan_id=$ruangan_id";
        
        if (execute($sql, $conn)) {
            echo json_encode(['status' => 'success', 'message' => 'Ruangan berhasil dihapus']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus ruangan']);
        }
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
?>
