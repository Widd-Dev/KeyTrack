<?php
/**
 * ========================================
 * KEYTRACK UNUGHA - DATABASE CONNECTION
 * ========================================
 * File konfigurasi koneksi ke database MySQL
 * Menggunakan PHP Native dengan MySQLi
 */

// Konfigurasi Database and Timezone
date_default_timezone_set('Asia/Jakarta');
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'keytrack_unugha');

// Koneksi ke Database
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Cek koneksi
    if ($conn->connect_error) {
        throw new Exception("Koneksi database gagal: " . $conn->connect_error);
    }
    
    // Set charset ke UTF-8
    $conn->set_charset("utf8mb4");
    
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}

// Fungsi untuk query SELECT
function query($sql, $conn) {
    $result = $conn->query($sql);
    
    if (!$result) {
        die("Query Error: " . $conn->error);
    }
    
    return $result;
}

// Fungsi untuk execute query (INSERT, UPDATE, DELETE)
function execute($sql, $conn) {
    if ($conn->query($sql) === TRUE) {
        return true;
    } else {
        return false;
    }
}

// Fungsi untuk escape string
function escape($string, $conn) {
    return $conn->real_escape_string($string);
}

// Fungsi untuk get last insert ID
function getLastId($conn) {
    return $conn->insert_id;
}

// Fungsi untuk eksekusi SELECT dengan Prepared Statement
function queryPrepared($conn, $sql, $types, ...$params) {
    if ($stmt = $conn->prepare($sql)) {
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        if (!$stmt->execute()) {
            die("Query Error: " . $stmt->error);
        }
        $result = $stmt->get_result();
        $stmt->close();
        return $result;
    }
    die("Statement Error: " . $conn->error);
}

// Fungsi untuk execute (INSERT, UPDATE, DELETE) dengan Prepared Statement
function executePrepared($conn, $sql, $types, ...$params) {
    if ($stmt = $conn->prepare($sql)) {
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $isSuccess = $stmt->execute();
        $stmt->close();
        return $isSuccess;
    }
    return false;
}

// Fungsi untuk format Rupiah
function formatRupiah($nominal) {
    return "Rp " . number_format($nominal, 0, ',', '.');
}

// Fungsi untuk format Tanggal
function formatDate($date) {
    $bulan = array(
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember'
    );
    
    $exp = explode('-', $date);
    return $exp[2] . ' ' . $bulan[(int)$exp[1]] . ' ' . $exp[0];
}

// Fungsi untuk format Waktu
function formatTime($time) {
    return date('H:i', strtotime($time));
}

// Fungsi untuk cek hari telat
function isLate($batas_pengembalian) {
    $batas = strtotime($batas_pengembalian);
    $now = strtotime(date('Y-m-d H:i:s'));
    
    return $now > $batas;
}

// Fungsi untuk hitung denda
// Denda bersifat flat: Rp 10.000 jika pengembalian melewati batas waktu
function hitungDenda($batas_pengembalian, $tanggal_pengembalian) {
    $batas       = strtotime($batas_pengembalian);
    $pengembalian = strtotime($tanggal_pengembalian);
    return ($pengembalian > $batas) ? 10000 : 0;
}
?>
