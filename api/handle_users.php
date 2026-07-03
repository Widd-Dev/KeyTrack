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
    
    // CREATE - Tambah User
    if ($action === 'add') {
        $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
        $username = isset($_POST['username']) ? trim($_POST['username']) : '';
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $password = isset($_POST['password']) ? trim($_POST['password']) : '';
        $role = isset($_POST['role']) ? $_POST['role'] : 'Petugas';
        $status = isset($_POST['status']) ? $_POST['status'] : 'Aktif';
        
        // Validasi
        if (empty($nama) || empty($username) || empty($email) || empty($password)) {
            echo json_encode(['status' => 'error', 'message' => 'Semua field harus diisi']);
            exit;
        }
        
        if (!isValidEmail($email)) {
            echo json_encode(['status' => 'error', 'message' => 'Email tidak valid']);
            exit;
        }
        
        // Cek username sudah ada
        $check = query("SELECT user_id FROM users WHERE username = '$username'", $conn);
        if ($check->num_rows > 0) {
            echo json_encode(['status' => 'error', 'message' => 'Username sudah terdaftar']);
            exit;
        }
        
        // Hash password
        $hashedPass = md5($password);
        
        $sql = "INSERT INTO users (nama, username, email, password, role, status, created_at) 
                VALUES ('$nama', '$username', '$email', '$hashedPass', '$role', '$status', NOW())";
        
        if (execute($sql, $conn)) {
            echo json_encode(['status' => 'success', 'message' => 'Pengguna berhasil ditambahkan']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menambahkan pengguna']);
        }
    }
    
    // UPDATE - Edit User
    elseif ($action === 'edit') {
        $user_id = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
        $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $role = isset($_POST['role']) ? $_POST['role'] : 'Petugas';
        $status = isset($_POST['status']) ? $_POST['status'] : 'Aktif';
        
        if (!$user_id || empty($nama) || empty($email)) {
            echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
            exit;
        }
        
        $sql = "UPDATE users SET nama='$nama', email='$email', role='$role', status='$status', updated_at=NOW() 
                WHERE user_id=$user_id";
        
        if (execute($sql, $conn)) {
            echo json_encode(['status' => 'success', 'message' => 'Pengguna berhasil diperbarui']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui pengguna']);
        }
    }
    
    // DELETE - Hapus User
    elseif ($action === 'delete') {
        $user_id = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
        
        if (!$user_id) {
            echo json_encode(['status' => 'error', 'message' => 'User ID tidak valid']);
            exit;
        }
        
        // Jangan hapus user admin (id 1)
        if ($user_id === 1) {
            echo json_encode(['status' => 'error', 'message' => 'Tidak bisa menghapus user admin']);
            exit;
        }
        
        $sql = "DELETE FROM users WHERE user_id=$user_id";
        
        if (execute($sql, $conn)) {
            echo json_encode(['status' => 'success', 'message' => 'Pengguna berhasil dihapus']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus pengguna']);
        }
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
?>
