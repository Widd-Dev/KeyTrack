<?php
/**
 * ========================================
 * HALAMAN PROFIL - KEYTRACK UNUGHA
 * ========================================
 */

$page_title = 'Profil Saya';

require_once('../includes/session.php');
require_once('../config/koneksi.php');

$user_id = $_SESSION['user_id'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE user_id = $user_id"));

$base_url = '../';
include '../includes/header.php';
?>

<div class="sidebar-layout">
    <?php include '../includes/sidebar.php'; ?>

    <main class="main-content">
        <?php include '../includes/navbar.php'; ?>

        <div class="content-wrapper">
        <div class="table-card" style="max-width: 800px; margin: 0 auto;">
            <div class="table-header">
                <h3>Pengaturan Profil</h3>
                <p style="font-size: 13px; color: var(--text-muted);">Perbarui informasi pribadi dan foto profil Anda.</p>
            </div>

            <form action="../api/profile_action.php" method="POST" enctype="multipart/form-data">
                <div class="profile-layout-container">
                    
                    <!-- Sisi Kiri: Foto -->
                    <div class="profile-photo-side">
                        <div style="width: 150px; height: 150px; border-radius: 50%; overflow: hidden; margin: 0 auto 16px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; border: 4px solid white; box-shadow: var(--shadow);">
                            <?php if($user['avatar']): ?>
                                <img src="<?php echo $base_url; ?>assets/images/avatars/<?php echo $user['avatar']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <i class="fas fa-user" style="font-size: 64px; color: #cbd5e1;"></i>
                            <?php endif; ?>
                        </div>
                        <input type="file" name="avatar" id="avatarInput" style="display: none;">
                        <button type="button" class="btn-icon" style="width: auto; padding: 0 16px;" onclick="document.getElementById('avatarInput').click()">
                            <i class="fas fa-camera"></i> Ganti Foto
                        </button>
                    </div>

                    <!-- Sisi Kanan: Input Form -->
                    <div class="profile-form-side">
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" value="<?php echo $user['nama']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" class="form-control" value="<?php echo $user['username']; ?>" disabled style="background: #f8fafc;">
                            <small color="var(--text-muted)">Username tidak dapat diubah.</small>
                        </div>

                        <div class="profile-grid-3">
                            <div class="form-group">
                                <label>NIM / NIP</label>
                                <input type="text" name="nim_nip" class="form-control" value="<?php echo isset($user['nim_nip']) ? $user['nim_nip'] : ''; ?>" placeholder="Masukkan NIM/NIP">
                            </div>
                            <div class="form-group">
                                <label>Program Studi</label>
                                <input type="text" name="jurusan" class="form-control" value="<?php echo isset($user['jurusan']) ? $user['jurusan'] : ''; ?>" placeholder="Masukkan Jurusan">
                            </div>
                            <div class="form-group">
                                <label>Semester</label>
                                <input type="number" name="semester" class="form-control" value="<?php echo isset($user['semester']) ? $user['semester'] : ''; ?>" placeholder="1-8">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="<?php echo $user['email']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Nomor Telepon (WhatsApp)</label>
                            <input type="text" name="phone" class="form-control" value="<?php echo $user['phone']; ?>">
                        </div>

                        <div class="form-group">
                            <label>Password Baru (Kosongkan jika tidak ingin mengubah)</label>
                            <input type="password" name="new_password" class="form-control" placeholder="******">
                        </div>

                        <div style="margin-top: 32px;">
                            <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div><!-- end table-card -->
        </div><!-- end content-wrapper -->
    </main>
</div><!-- end sidebar-layout -->

<?php include '../includes/footer.php'; ?>
