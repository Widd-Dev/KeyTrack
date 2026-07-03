<?php
// Sync avatar dari database ke session agar selalu up-to-date
if (isset($_SESSION['user_id']) && isset($conn)) {
    $sync_uid = (int)$_SESSION['user_id'];
    $sync_q = mysqli_query($conn, "SELECT avatar FROM users WHERE user_id = $sync_uid");
    if ($sync_q && $sync_row = mysqli_fetch_assoc($sync_q)) {
        $_SESSION['avatar'] = $sync_row['avatar'];
    }
}

// Hitung jumlah peminjaman aktif untuk badge
$count_active = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE status = 'Aktif'"))['total'];
// Inisial nama pengguna untuk avatar
$nama_session = isset($_SESSION['nama']) ? $_SESSION['nama'] : 'User';
$role_session = isset($_SESSION['role']) ? $_SESSION['role'] : 'Pengguna';
$words = explode(' ', $nama_session);
$initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
?>
<aside class="sidebar">
    <button class="sidebar-close" onclick="toggleSidebar()" aria-label="Close sidebar">
        <i class="fas fa-times"></i>
    </button>
    <div class="sidebar-header">
        <img src="<?php echo $base_url; ?>assets/images/logo-unugha.png" alt="Logo UNUGHA">
        <div class="brand-text">
            <h3>KeyTrack</h3>
            <span>UNUGHA Cilacap</span>
        </div>
    </div>

    <nav class="sidebar-menu">
        <p class="menu-label">Menu Utama</p>
        <ul>
            <li>
                <a href="<?php echo $base_url; ?>pages/dashboard.php" class="<?php echo $page_title == 'Dashboard' ? 'active' : ''; ?>">
                    <i class="fas fa-home"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="<?php echo $base_url; ?>pages/peminjaman.php" class="<?php echo $page_title == 'Peminjaman Kunci' ? 'active' : ''; ?>">
                    <i class="fas fa-key"></i> Peminjaman
                    <?php if($count_active > 0): ?>
                    <span style="background:var(--primary); color:white; font-size:10px; font-weight:700; padding:2px 7px; border-radius:20px; margin-left:auto;"><?php echo $count_active; ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li>
                <a href="<?php echo $base_url; ?>pages/pengembalian.php" class="<?php echo $page_title == 'Pengembalian' ? 'active' : ''; ?>">
                    <i class="fas fa-undo"></i> Pengembalian
                </a>
            </li>
            <li>
                <a href="<?php echo $base_url; ?>pages/riwayat.php" class="<?php echo $page_title == 'Riwayat' ? 'active' : ''; ?>">
                    <i class="fas fa-history"></i> Riwayat
                </a>
            </li>
        </ul>

        <?php if($role_session == 'Admin'): ?>
        <p class="menu-label" style="margin-top: 16px;">Manajemen</p>
        <ul>
            <li>
                <a href="<?php echo $base_url; ?>pages/ruangan.php" class="<?php echo $page_title == 'Data Ruangan' ? 'active' : ''; ?>">
                    <i class="fas fa-building"></i> Data Ruangan
                </a>
            </li>
            <li>
                <a href="<?php echo $base_url; ?>pages/kunci.php" class="<?php echo $page_title == 'Data Kunci' ? 'active' : ''; ?>">
                    <i class="fas fa-tags"></i> Data Kunci
                </a>
            </li>
            <li>
                <a href="<?php echo $base_url; ?>pages/users.php" class="<?php echo $page_title == 'Data Pengguna' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i> Data Pengguna
                </a>
            </li>
            <li>
                <a href="<?php echo $base_url; ?>pages/laporan.php" class="<?php echo $page_title == 'Laporan' ? 'active' : ''; ?>">
                    <i class="fas fa-file-alt"></i> Laporan
                </a>
            </li>
        </ul>
        <?php endif; ?>


        <p class="menu-label" style="margin-top: 16px;">Pengaturan</p>
        <ul>
            <li>
                <a href="<?php echo $base_url; ?>pages/profile.php" class="<?php echo $page_title == 'Profil Saya' ? 'active' : ''; ?>">
                    <i class="fas fa-user-cog"></i> Profil Saya
                </a>
            </li>
            <li>
                <a href="<?php echo $base_url; ?>auth/logout.php" style="color: #ef4444;">
                    <i class="fas fa-sign-out-alt"></i> Keluar
                </a>
            </li>
        </ul>
    </nav>

    <div class="sidebar-footer">
        <div class="profile-card">
            <?php if (!empty($_SESSION['avatar'])): ?>
                <img src="<?php echo $base_url; ?>assets/images/avatars/<?php echo htmlspecialchars($_SESSION['avatar']); ?>" style="width: 38px; height: 38px; border-radius: 10px; object-fit: cover;">
            <?php else: ?>
                <div class="avatar-initial"><?php echo $initials; ?></div>
            <?php endif; ?>
            <div class="profile-info">
                <h4><?php echo htmlspecialchars($nama_session); ?></h4>
                <p><?php echo htmlspecialchars($role_session); ?></p>
            </div>
        </div>
    </div>
</aside>
<div class="sidebar-backdrop" onclick="toggleSidebar()"></div>
