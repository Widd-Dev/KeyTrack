<?php
/**
 * ========================================
 * HEADER - Meta Tags dan Resources
 * ========================================
 */
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="KeyTrack UNUGHA - Sistem Administrasi Peminjaman Kunci Ruangan">
    <meta name="author" content="Your Name">
    <meta name="keywords" content="kunci, peminjaman, administrasi">
    <title><?php echo isset($page_title) ? $page_title . ' - KeyTrack UNUGHA' : 'KeyTrack UNUGHA'; ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Google Font Inter & Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

    <!-- Global CSS -->
    <link rel="stylesheet" href="<?php echo isset($base_url) ? $base_url : '../'; ?>assets/css/modern.css">
    
    <!-- Page-specific CSS -->
    <?php if (isset($page_css)): ?>
        <link rel="stylesheet" href="<?php echo isset($base_url) ? $base_url : '../'; ?>assets/css/<?php echo $page_css; ?>">
    <?php endif; ?>
    <style>
        .site-flash{position:fixed;right:20px;top:20px;padding:12px 18px;border-radius:8px;color:#fff;z-index:1100;box-shadow:0 6px 18px rgba(0,0,0,0.12);font-weight:600}
        .site-flash-success{background:#16a34a}
        .site-flash-danger{background:#dc2626}
        .site-flash-info{background:#2563eb}
        @media(max-width:600px){.site-flash{left:12px;right:12px;width:auto;top:12px}}
    </style>
</head>
<body>
<?php
// Flash message support via ?msg=
$flash = '';
if (isset($_GET['msg'])) {
    $m = $_GET['msg'];
    $map = [
        'added' => ['type' => 'success', 'text' => 'Berhasil ditambahkan.'],
        'updated' => ['type' => 'success', 'text' => 'Perubahan disimpan.'],
        'deleted' => ['type' => 'success', 'text' => 'Data dihapus.'],
        'error' => ['type' => 'danger', 'text' => 'Terjadi kesalahan, coba lagi.'],
        'borrowed' => ['type' => 'success', 'text' => 'Peminjaman berhasil.'],
        'constrained' => ['type' => 'danger', 'text' => 'Tidak bisa dihapus: terdapat data terkait.'],
        'added_user' => ['type' => 'success', 'text' => 'Pengguna berhasil dibuat.']
    ];
    if (isset($map[$m])) {
        $flash = '<div id="siteFlash" class="site-flash site-flash-'.htmlspecialchars($map[$m]['type']).'">'.htmlspecialchars($map[$m]['text']).'</div>';
    } else {
        $flash = '<div id="siteFlash" class="site-flash site-flash-info">'.htmlspecialchars($m).'</div>';
    }
    echo $flash;
}
?>

