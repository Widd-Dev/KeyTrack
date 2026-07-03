<nav class="navbar">
    <button class="navbar-hamburger" aria-label="Toggle menu" onclick="toggleSidebar()" style="background:none;border:none;color:white;font-size:20px;">
        <i class="fas fa-bars"></i>
    </button>
    <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" placeholder="Search keys, rooms...">
    </div>

    <div class="marquee-container" style="flex:1; overflow:hidden; white-space:nowrap; margin: 0 20px; color: rgba(255,255,255,0.9); font-weight: 500; font-size: 14px;">
        <marquee behavior="scroll" direction="left" scrollamount="5">
            Selamat Datang di Sistem Administrasi Peminjaman Kunci Ruangan (KeyTrack) Universitas Nahdlatul Ulama Al Ghazali Cilacap - Harap jaga kebersihan ruangan dan kembalikan kunci tepat pada waktunya!
        </marquee>
    </div>

    <div class="navbar-right">
        <i class="fas fa-ellipsis-h"></i>
        <i class="far fa-envelope"></i>
        <i class="fas fa-home"></i>
        
        <div class="user-menu">
            <button class="user-btn" aria-haspopup="true" aria-expanded="false">
                <?php if (!empty($_SESSION['avatar'])): ?>
                    <img src="<?php echo isset($base_url) ? $base_url : '../'; ?>assets/images/avatars/<?php echo htmlspecialchars($_SESSION['avatar']); ?>" alt="avatar" class="user-avatar-img">
                <?php else: ?>
                    <div class="nav-avatar"><?php echo substr($_SESSION['nama'], 0, 1) . (strpos($_SESSION['nama'], ' ') ? substr(strrchr($_SESSION['nama'], ' '), 1, 1) : ''); ?></div>
                <?php endif; ?>
                <span class="user-name"><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                <i class="fas fa-caret-down" style="margin-left:8px;color:rgba(255,255,255,0.85);"></i>
            </button>
            <div class="user-dropdown" role="menu">
                <a href="<?php echo isset($base_url) ? $base_url : '../'; ?>pages/profile.php">Profil</a>
                <a href="<?php echo isset($base_url) ? $base_url : '../'; ?>auth/logout.php">Logout</a>
            </div>
        </div>
    </div>
</nav>
