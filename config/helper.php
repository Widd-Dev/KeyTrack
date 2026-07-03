<?php
/**
 * ========================================
 * HELPER FUNCTIONS
 * ========================================
 * File untuk fungsi-fungsi helper
 */

// ====================================
// STRING FUNCTIONS
// ====================================

/**
 * Capitalize first letter
 */
function capitalize($string) {
    return ucfirst(strtolower($string));
}

/**
 * Capitalize each word
 */
function titleCase($string) {
    return ucwords(strtolower($string));
}

/**
 * Generate random string
 */
function randomString($length = 10) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $string = '';
    for ($i = 0; $i < $length; $i++) {
        $string .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $string;
}

// ====================================
// VALIDATION FUNCTIONS
// ====================================

/**
 * Validate email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Validate phone number
 */
function isValidPhone($phone) {
    return preg_match('/^[0-9\-\+\(\)\s]+$/', $phone);
}

/**
 * Validate username
 */
function isValidUsername($username) {
    return preg_match('/^[a-zA-Z0-9_\.]{3,20}$/', $username);
}

// ====================================
// DATE FUNCTIONS
// ====================================

/**
 * Get current datetime
 */
function getCurrentDateTime() {
    return date('Y-m-d H:i:s');
}

/**
 * Get current date
 */
function getCurrentDate() {
    return date('Y-m-d');
}

/**
 * Get current time
 */
function getCurrentTime() {
    return date('H:i:s');
}

/**
 * Format date to Indonesian
 */
function formatDateID($date) {
    $months = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
               'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    
    $timestamp = strtotime($date);
    $day = date('d', $timestamp);
    $month = $months[(int)date('m', $timestamp)];
    $year = date('Y', $timestamp);
    
    return "$day $month $year";
}

// ====================================
// ARRAY FUNCTIONS
// ====================================

/**
 * Check if array is associative
 */
function isAssocArray($arr) {
    if (!is_array($arr)) return false;
    $keys = array_keys($arr);
    return $keys !== array_keys($keys);
}

/**
 * Search in array
 */
function arraySearch($array, $search, $key) {
    foreach ($array as $item) {
        if (isset($item[$key]) && $item[$key] == $search) {
            return $item;
        }
    }
    return null;
}

// ====================================
// FILE FUNCTIONS
// ====================================

/**
 * Get file extension
 */
function getFileExtension($filename) {
    return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
}

/**
 * Check if file is image
 */
function isImage($filename) {
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    return in_array(getFileExtension($filename), $allowed);
}

/**
 * Get human readable file size
 */
function humanFileSize($size) {
    $units = ['B', 'KB', 'MB', 'GB'];
    for ($i = 0; $size >= 1024 && $i < count($units) - 1; $i++) {
        $size /= 1024;
    }
    return round($size, 2) . ' ' . $units[$i];
}

// ====================================
// RESPONSE FUNCTIONS
// ====================================

/**
 * JSON response
 */
function jsonResponse($status, $message, $data = null) {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => $status,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

/**
 * Redirect
 */
function redirect($url) {
    header("Location: $url");
    exit;
}

/**
 * Back
 */
function back() {
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}

// ====================================
// PAGINATION FUNCTIONS
// ====================================

/**
 * Calculate pagination
 */
function paginate($total, $limit, $current_page) {
    $total_pages = ceil($total / $limit);
    $offset = ($current_page - 1) * $limit;
    
    return [
        'total' => $total,
        'limit' => $limit,
        'current_page' => $current_page,
        'total_pages' => $total_pages,
        'offset' => $offset,
        'has_prev' => $current_page > 1,
        'has_next' => $current_page < $total_pages
    ];
}

?>
